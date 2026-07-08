package com.aiwhata.gen

import android.content.Intent
import android.os.Bundle
import android.widget.ScrollView
import android.widget.TextView
import androidx.activity.ComponentActivity

class CrashActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        val errorText = intent.getStringExtra("error") ?: "Unknown Error"

        val textView = TextView(this).apply {
            text = "APP CRASHED:\n\n$errorText"
            textSize = 12f
            setPadding(32, 32, 32, 32)
        }
        val scrollView = ScrollView(this).apply {
            addView(textView)
        }

        setContentView(scrollView)
    }
}
