package com.aiwhata.gen.api

import retrofit2.Call
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory
import retrofit2.http.*

interface ApiService {
    @POST("v1/agent/login")
    fun login(@Body request: LoginRequest): Call<LoginResponse>

    @GET("v1/agent/tasks")
    fun getTasks(@Header("Authorization") token: String): Call<TaskResponse>

    @POST("v1/agent/report")
    fun reportTask(
        @Header("Authorization") token: String,
        @Body request: ReportRequest
    ): Call<ReportResponse>
}

object RetrofitClient {
    // Replace with your actual domain
    private const val BASE_URL = "https://aiwhat.in/api/"

    val instance: ApiService by lazy {
        val retrofit = Retrofit.Builder()
            .baseUrl(BASE_URL)
            .addConverterFactory(GsonConverterFactory.create())
            .build()
        retrofit.create(ApiService::class.java)
    }
}
