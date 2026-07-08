<?php

namespace Modules\Landingpage\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\LandingpagePro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Helpers\MyFunction;
use Modules\Whatsapp\Models\Berkala;
use App\Helpers\WhatsappHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class LandingpageProFormController extends Controller
{
    /**
     * Handle form submission from public landing page
     */
    public function submit(Request $request, $url)
    {
        try {
            // Find landing page
            $lp = LandingpagePro::where('url', $url)->where('status', true)->firstOrFail();
            
            // Validate basic required fields
            $request->validate([
                'form_data' => 'required|array'
            ]);

            $formData = $request->form_data;
            
            // Get field configuration from landing page
            $lpFields = collect($lp->components)->firstWhere('type', 'contact_form')['data']['fields'] ?? [];
            
            // Initialize contact data
            $contactData = [
                'category' => 'LP Pro: ' . $lp->title,
                'tags' => $lp->contact_tags,
                'ai_id' => $lp->ai_assistant_id,
                'source' => $request->utm_source ?: ($request->source ?: 'Landing Page'),
            ];
            
            $customFields = [];
            
            // Map form data to database columns using dbMapping
            foreach ($formData as $fieldName => $fieldValue) {
                // Find field configuration
                $fieldConfig = collect($lpFields)->firstWhere('label', $fieldName);
                
                if ($fieldConfig && isset($fieldConfig['dbMapping'])) {
                    $dbColumn = $fieldConfig['dbMapping'];
                    
                    // Handle phone formatting
                    if ($dbColumn === 'phone') {
                        $fieldValue = MyFunction::phone_format($fieldValue);
                    }
                    
                    // Map to appropriate column
                    if ($dbColumn === 'custom_data') {
                        $customFields[$fieldName] = $fieldValue;
                    } else {
                        $contactData[$dbColumn] = $fieldValue;
                    }
                } else {
                    // Fallback: if no mapping found, put in custom_data
                    $customFields[$fieldName] = $fieldValue;
                }
            }
            
            // Add custom_data if exists
            if (!empty($customFields)) {
                $contactData['custom_data'] = json_encode($customFields);
            }
            
            // Set user context for Contact model (uses dynamic table per user)
            $userId = $lp->user_id;
            \Illuminate\Support\Facades\Auth::onceUsingId($userId);
            
            // Create or update contact
            if (!empty($contactData['phone'])) {
                // FAILSAFE: Ensure phone is correctly formatted regardless of how it was mapped
                $contactData['phone'] = MyFunction::phone_format($contactData['phone']);
                
                $existingContact = Contact::where('phone', $contactData['phone'])
                    ->where('category', $contactData['category'])
                    ->first();
                
                if ($existingContact) {
                    $existingContact->update($contactData);
                    $contact = $existingContact;
                } else {
                    $contact = Contact::create($contactData);
                }
            } else {
                $contact = Contact::create($contactData);
            }
            
            // --- DEDUCT INVENTORY STOCK AUTOMATICALLY ---
            if ($lp->inventory_product_id) {
                try {
                    $product = \Modules\Inventory\Models\InventoryProduct::with('supplier')->find($lp->inventory_product_id);
                    if ($product) {
                        $product->decrement('stock', 1);
                        
                        // Refresh product model to get updated stock
                        $product->refresh();
                        
                        // Log Transaction
                        \Modules\Inventory\Models\InventoryTransaction::create([
                            'user_id' => $lp->user_id,
                            'product_id' => $product->id,
                            'type' => 'out',
                            'quantity' => 1,
                            'price' => $product->price,
                            'notes' => 'Checkout otomatis dari Landing Page: ' . $lp->title,
                            'transaction_date' => now()
                        ]);
                        
                        // Auto restock warning to supplier if stock drops below minimum
                        if ($product->stock < $product->min_stock && $product->supplier && !empty($product->supplier->phone)) {
                            $supplierPhone = MyFunction::phone_format($product->supplier->phone);
                            $supplierMsg = "⚠️ *PERINGATAN STOK MENIPIS* ⚠️\n\n"
                                . "Yth. Mitra Supplier *{$product->supplier->name}*,\n\n"
                                . "Diinformasikan bahwa stok produk kami berikut ini telah berada di bawah batas aman minimum:\n"
                                . "• Produk: *{$product->name}*\n"
                                . "• Sisa Stok: *{$product->stock} {$product->unit}*\n"
                                . "• Batas Aman: *{$product->min_stock} {$product->unit}*\n\n"
                                . "Mohon untuk mempersiapkan pengiriman/restock produk tersebut. Terima kasih! 🙏";
                            
                            WhatsappHelper::send($lp->device_id, $supplierPhone, $supplierMsg);
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Inventory Stock Deduction failed: ' . $e->getMessage());
                }
            }
            
            // Send WhatsApp notification if device is configured
            if ($lp->device_id) {
                $this->sendWhatsAppNotification($lp, $contact, $formData);
            }

            // --- TRIGGER WEBHOOK ---
            if ($lp->webhook_url) {
                try {
                    Http::post($lp->webhook_url, [
                        'lp_title' => $lp->title,
                        'url' => $lp->url,
                        'contact' => $contact->toArray(),
                        'form_data' => $formData,
                        'timestamp' => now()->toDateTimeString()
                    ]);
                } catch (\Exception $e) {
                    Log::error('Webhook failed: ' . $e->getMessage());
                }
            }

            // --- AUTO REPLY TO CUSTOMER ---
            if ($lp->enable_auto_reply && $lp->auto_reply_message && !empty($contact->phone)) {
                $replyMsg = MyFunction::ReplaceArray(collect($contact)->toArray(), $lp->auto_reply_message);
                
                $response = WhatsappHelper::send($lp->device_id, $contact->phone, $replyMsg);
                
                $tableAntrian = 'zu' . $lp->user_id . '_antrians';
                if (!\Illuminate\Support\Facades\Schema::hasTable($tableAntrian)) {
                    \Illuminate\Support\Facades\DB::statement("CREATE TABLE IF NOT EXISTS {$tableAntrian} LIKE antrians");
                }
                
                if ($response && isset($response->message) && $response->message === 'Terkirim') {
                    \Illuminate\Support\Facades\DB::table($tableAntrian)->insert([
                        'user_id' => $lp->user_id,
                        'device_id' => $lp->device_id,
                        'phone' => $contact->phone,
                        'message' => $replyMsg,
                        'status' => 2,
                        'pause' => 1,
                        'judul' => 'LP Pro: ' . $lp->title,
                        'report' => 'Terkirim',
                        'sent_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    Log::info('WhatsApp Auto-Reply sent for LP: ' . $lp->title . ' to Customer: ' . $contact->phone);
                } else {
                    \Illuminate\Support\Facades\DB::table($tableAntrian)->insert([
                        'user_id' => $lp->user_id,
                        'device_id' => $lp->device_id,
                        'phone' => $contact->phone,
                        'message' => $replyMsg,
                        'status' => 1,
                        'pause' => 1,
                        'judul' => 'LP Pro: ' . $lp->title,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // --- SCHEDULE FOLLOW-UP SEQUENCE (BERKALA) ---
            if ($lp->berkala_id && !empty($contact->phone)) {
                $berkalas = Berkala::where('proses_id', $lp->berkala_id)->get();
                foreach ($berkalas as $b) {
                    $tanggal = Carbon::now()->addDays($b->hari)->format('Y-m-d');
                    $followupMsg = MyFunction::ReplaceArray(collect($contact)->toArray(), $b->message);
                    
                    Berkala::create([
                        'user_id' => $lp->user_id,
                        'device_id' => $lp->device_id,
                        'category' => $contact->phone, // In Berkala model, category is used for phone in some contexts or vice-versa? 
                                                      // Actually, in LandingpageController it uses $formatPhone as category
                        'message' => $followupMsg,
                        'jam' => $b->jam,
                        'tanggal' => $tanggal,
                        'status' => 0,
                    ]);
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih! Data Anda telah kami terima.',
                'contact_id' => $contact->id
            ]);
            
        } catch (\Exception $e) {
            Log::error('Landing Page Pro Form Submission Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan. Silakan coba lagi.'
            ], 500);
        }
    }
    
    /**
     * Send WhatsApp notification to admin
     */
    private function sendWhatsAppNotification($lp, $contact, $formData)
    {
        try {
            $user = $lp->user;
            if (!$user) return;

            // Target number for notification
            $targetPhone = $user->phone;

            // Lead Rotator Logic
            if ($lp->enable_lead_rotator && !empty($lp->rotator_numbers)) {
                $numbers = $lp->rotator_numbers;
                $nextIndex = ($lp->last_rotator_index + 1) % count($numbers);
                
                $targetPhone = MyFunction::phone_format($numbers[$nextIndex]);
                
                // Update last index
                $lp->update(['last_rotator_index' => $nextIndex]);
                
                Log::info("Lead Rotated to: " . $targetPhone . " (Index: " . $nextIndex . ")");
            }

            if (empty($targetPhone)) return;

            // Build message
            $message = "🔔 *DATA BARU MASUK*\n\n";
            $message .= "Kami menerima submission baru dari landing page profesional Anda.\n\n";
            $message .= "📄 *Sumber:* {$lp->title}\n";
            $message .= "👤 *Nama:* " . ($contact->name ?? '-') . "\n";
            $message .= "📱 *WhatsApp:* " . ($contact->phone ?? '-') . "\n";
            $message .= "📅 *Waktu:* " . now()->format('d/m/Y H:i') . "\n\n";
            
            $message .= "*📋 Detail Lengkap:* \n";
            foreach ($formData as $key => $value) {
                if ($key === '_token') continue;
                $message .= "• {$key}: {$value}\n";
            }
            
            $message .= "\n_Silakan cek menu Kontak di dashboard AiWhat untuk follow-up._";
            
            // Send via WhatsappHelper
            WhatsappHelper::send($lp->device_id, $targetPhone, $message);
            
            Log::info('WhatsApp notification sent for LP: ' . $lp->title . ' to ' . $targetPhone);
            
        } catch (\Exception $e) {
            Log::error('WhatsApp notification error: ' . $e->getMessage());
        }
    }
}
