<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\MobileAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MobileAgentController extends Controller
{
    /**
     * APK Login to connect device to user account
     */
    public function login(Request $request)
    {
        // Ensure we return JSON even if the client doesn't specify it
        if (!$request->expectsJson()) {
            $request->headers->set('Accept', 'application/json');
        }

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'nullable',
            'device_model' => 'nullable',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid login details'], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('mobile_agent')->plainTextToken;

        $deviceName = $request->device_name ?: 'Mobile Device (' . ($request->device_model ?: 'Android') . ')';

        // Register or Update Mobile Agent
        $agent = MobileAgent::updateOrCreate(
            ['user_id' => $user->id, 'device_name' => $deviceName],
            [
                'device_model' => $request->device_model,
                'agent_token' => $token,
                'is_online' => true,
                'last_seen_at' => now(),
            ]
        );

        return response()->json([
            'message' => 'Logged in successfully',
            'agent_token' => $token,
            'token' => $token, // Backward compatibility for old APK
            'user' => $user->name,
        ]);
    }

    /**
     * Get pending messages for Mobile Agent
     */
    public function getTasks(Request $request)
    {
        $user = $request->user();
        
        // Identify which token is currently polling
        $tokenId = $user->currentAccessToken()->id;

        // Update last seen for the specific agent ONLY
        $agents = MobileAgent::where('user_id', $user->id)->get();
        foreach ($agents as $agent) {
            if ($agent->agent_token) {
                $parts = explode('|', $agent->agent_token);
                if (isset($parts[0]) && $parts[0] == $tokenId) {
                    $agent->update([
                        'is_online' => true,
                        'last_seen_at' => now()
                    ]);
                    break;
                }
            }
        }

        // Use dynamic table for this user (zu{user_id}_antrians)
        $antrian = new Antrian();
        $antrian->setDynamicTable($user->id);

        // Cleanup stuck tasks: If a task has been in status 6 (Processing) for more than 15 minutes,
        // it means the APK crashed or was closed before it could report the status.
        // We mark it as failed (3) instead of retrying to prevent duplicate messages.
        $antrian->newQuery()
            ->where('sending_mode', 'mobile')
            ->where('status', 6)
            ->where('updated_at', '<', now()->subMinutes(15))
            ->update([
                'status' => 3,
                'report' => 'Failed: Agent terputus/ditutup paksa sebelum mengonfirmasi status.'
            ]);

        // Status 1 is 'Pending' in aiwhat.in system
        $tasks = $antrian->newQuery()
            ->where('sending_mode', 'mobile')
            ->whereIn('status', [1, 4]) // Include status 4 (previously failed) so they can be retried
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->limit(1)
            ->get();

        // Reserve the tasks (Status 6 = Processing) to prevent other devices from sending them
        if ($tasks->count() > 0) {
            $antrian->newQuery()->whereIn('id', $tasks->pluck('id'))->update(['status' => 6]);
        }

        // Add media_url if file exists
        $tasks->transform(function ($task) {
            if (!empty($task->file)) {
                $task->media_url = url('storage/' . str_replace('public/', '', $task->file));
            } else {
                $task->media_url = null;
            }
            return $task;
        });

        return response()->json([
            'tasks' => $tasks
        ]);
    }

    /**
     * Report task status from APK
     */
    public function reportTask(Request $request)
    {
        $request->validate([
            'task_id' => 'required',
            'status' => 'required', // APK might send 'sent' or 'failed'
            'error_message' => 'nullable'
        ]);

        $user = $request->user();
        
        $antrian = new Antrian();
        $antrian->setDynamicTable($user->id);

        $task = $antrian->newQuery()->where('id', $request->task_id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Map APK status to system status
        // 2: Terkirim (Sent), 3: Gagal (Failed)
        $newStatus = 3; 
        if ($request->status === 'sent' || $request->status == 2) {
            $newStatus = 2;
        }

        $task->update([
            'status' => $newStatus,
            'sent_at' => $newStatus === 2 ? now() : $task->sent_at,
            'report' => $request->error_message ?: ($newStatus === 2 ? 'Sent via Mobile Agent' : 'Failed via Mobile Agent'),
        ]);

        return response()->json([
            'message' => 'Status updated successfully'
        ]);
    }
}
