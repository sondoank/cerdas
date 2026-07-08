package com.aiwhata.gen.service

import android.accessibilityservice.AccessibilityService
import android.os.Bundle
import android.util.Log
import android.view.accessibility.AccessibilityEvent
import android.view.accessibility.AccessibilityNodeInfo
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.delay
import kotlinx.coroutines.launch

class WhatsAppAccessibilityService : AccessibilityService() {

    companion object {
        @Volatile
        var isTaskRunning = false
    }

    private var isProcessing = false

    override fun onAccessibilityEvent(event: AccessibilityEvent?) {
        if (event == null) return

        if (!isTaskRunning) return // DO NOT interfere with manual user typing!

        val rootNode = rootInActiveWindow ?: return

        // Verify we are in WhatsApp
        val packageName = event.packageName?.toString()
        if (packageName == "com.whatsapp" || packageName == "com.whatsapp.w4b") {
            if (isProcessing) return
            
            // 1. Find Message Input Field
            val messageInputNodes = rootNode.findAccessibilityNodeInfosByViewId("$packageName:id/entry")
            if (messageInputNodes.isNotEmpty()) {
                val messageInput = messageInputNodes[0]
                val currentText = messageInput.text?.toString() ?: ""
                if (currentText.isNotEmpty()) {
                    var sendButton: AccessibilityNodeInfo? = null

                    // Strategy 1: Find by dynamic View ID
                    val sendButtonNodes = rootNode.findAccessibilityNodeInfosByViewId("$packageName:id/send")
                    if (sendButtonNodes.isNotEmpty()) {
                        sendButton = sendButtonNodes[0]
                    }

                    // Strategy 2: Fallback to Content Description ("Kirim" or "Send")
                    if (sendButton == null) {
                        val allNodes = rootNode.findAccessibilityNodeInfosByText("Kirim")
                        sendButton = allNodes.firstOrNull { it.className == "android.widget.ImageButton" || it.className == "android.widget.ImageView" }
                    }
                    if (sendButton == null) {
                        val allNodes = rootNode.findAccessibilityNodeInfosByText("Send")
                        sendButton = allNodes.firstOrNull { it.className == "android.widget.ImageButton" || it.className == "android.widget.ImageView" }
                    }

                    if (sendButton != null) {
                        isProcessing = true
                        
                        CoroutineScope(Dispatchers.Main).launch {
                            try {
                                sendButton.performAction(AccessibilityNodeInfo.ACTION_CLICK)
                                Log.d("WA_AGENT", "Message Sent Automatically")
                                
                                delay(1000)
                                sendBroadcast(android.content.Intent("com.aiwhata.gen.TASK_COMPLETED").apply {
                                    putExtra("status", "success")
                                })
                                
                                performGlobalAction(GLOBAL_ACTION_BACK)
                                delay(500)
                                performGlobalAction(GLOBAL_ACTION_BACK)
                            } finally {
                                delay(3000)
                                isProcessing = false
                                isTaskRunning = false // Reset the flag here
                            }
                        }
                    }
                }
            }
        }
    }

    override fun onInterrupt() {
        Log.d("WA_AGENT", "Accessibility Interrupted")
    }
}
