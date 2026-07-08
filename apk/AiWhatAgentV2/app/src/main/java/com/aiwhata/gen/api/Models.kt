package com.aiwhata.gen.api

data class LoginRequest(
    val email: String,
    val password: String,
    val device_name: String
)

data class LoginResponse(
    val agent_token: String?,
    val message: String?
)

data class TaskResponse(
    val status: String,
    val tasks: List<AgentTask>?
)

data class AgentTask(
    val id: String,
    val phone: String,
    val message: String,
    val media_url: String?
)

data class ReportRequest(
    val task_id: String,
    val status: String,
    val error_message: String? = null
)

data class ReportResponse(
    val status: String,
    val message: String?
)
