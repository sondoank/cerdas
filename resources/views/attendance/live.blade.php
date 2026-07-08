<div x-data="{ innerTab: 'live' }" class="mb-6">
        <div class="flex gap-2 mb-4 bg-gray-100 dark:bg-bgDark p-1 rounded-xl w-fit">
            <button @click="innerTab = 'live'" 
                    :class="innerTab === 'live' ? 'bg-primaryColor text-white shadow' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900'"
                    class="px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2">
                <i class="fas fa-rss"></i> Aliran Absensi Live
            </button>
            <button @click="innerTab = 'heatmap'"
                    :class="innerTab === 'heatmap' ? 'bg-primaryColor text-white shadow' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900'"
                    class="px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2">
                <i class="fas fa-chart-pie"></i> Analitik & Heatmap
            </button>
            <button @click="innerTab = 'assistant'"
                    :class="innerTab === 'assistant' ? 'bg-primaryColor text-white shadow' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900'"
                    class="px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2">
                <i class="fas fa-robot"></i> Asisten Cerdas
            </button>
        </div>

        <div x-show="innerTab === 'live'" class="bg-white dark:bg-bgDark2 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-white/5">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-bolt text-orange-500"></i> Aliran Absensi
                    </h3>
                    <p class="text-sm text-gray-500">Daftar kehadiran berdasarkan tanggal.</p>
                </div>
                <div class="flex gap-2 items-center">
                    <input type="date" class="px-3 py-2 border border-gray-200 dark:border-white/10 rounded-lg text-sm bg-transparent dark:text-white">
                    <div class="bg-gray-100 dark:bg-white/5 rounded-lg p-1 flex text-sm">
                        <button class="px-3 py-1 rounded hover:bg-white hover:shadow transition">2 Hari Lalu</button>
                        <button class="px-3 py-1 rounded hover:bg-white hover:shadow transition">Kemarin</button>
                        <button class="px-3 py-1 rounded bg-primaryColor text-white shadow">Hari Ini</button>
                    </div>
                </div>
            </div>
            
            <div class="text-center py-10 bg-gray-50 dark:bg-white/5 rounded-xl border border-dashed border-gray-200 dark:border-white/10">
                <button class="mb-4 bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400 px-4 py-2 rounded-full text-sm font-semibold flex items-center gap-2 mx-auto hover:bg-blue-100 transition">
                    <i class="fas fa-sync fa-spin"></i> Live
                </button>
                <div class="text-gray-400 dark:text-gray-500 mb-2">
                    <i class="fas fa-inbox text-4xl"></i>
                </div>
                <p class="text-sm text-gray-500">Pilih tanggal untuk melihat daftar riwayat absen</p>
            </div>
        </div>

        <div x-show="innerTab === 'heatmap'" style="display: none;" class="bg-white dark:bg-bgDark2 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-white/5">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Analitik & Heatmap</h3>
            <div class="h-64 bg-gray-100 dark:bg-white/5 rounded-xl flex items-center justify-center text-gray-400">
                Area Peta/Heatmap (Akan Segera Tersedia)
            </div>
        </div>

        <div x-show="innerTab === 'assistant'" style="display: none;" class="bg-white dark:bg-bgDark2 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-white/5">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Asisten HR Cerdas</h3>
            <div class="h-64 bg-gray-100 dark:bg-white/5 rounded-xl flex items-center justify-center text-gray-400">
                Chatbot HR (Akan Segera Tersedia)
            </div>
        </div>
</div>
