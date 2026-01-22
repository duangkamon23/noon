<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองตั๋วภาพยนตร์</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8fafc; }
        .gradient-bg { background: linear-gradient(to right, #2563eb, #60a5fa); }
    </style>
</head>
<body>

    <header class="gradient-bg p-6 shadow-lg">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-4 justify-center items-center">
            <select class="w-full md:w-64 p-3 rounded-md border-none focus:ring-2 focus:ring-blue-300 outline-none">
                <option>เลือกโรงภาพยนตร์</option>
            </select>
            <select class="w-full md:w-64 p-3 rounded-md border-none focus:ring-2 focus:ring-blue-300 outline-none">
                <option>เลือกภาพยนตร์</option>
            </select>
            <a href="index.php" class="btn btn-glass w-100 mt-3">
            <button class="w-full md:w-40 bg-white text-blue-600 font-bold py-3 rounded-md hover:bg-gray-100 transition">
                หน้าหลัก
            </button>
</a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto py-10 px-4">
        <h2 class="text-3xl font-bold text-center text-blue-800 mb-10">กำลังฉาย</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition duration-300 border border-gray-100">
                <div class="relative">
                    <img src="img/dot.jpg" alt="Stray Kids" class="w-full h-[400px] object-cover">
                    <div class="absolute bottom-0 w-full bg-red-600 text-white text-center py-1 font-bold tracking-wider uppercase text-sm">
                        Advance Ticket
                    </div>
                </div>
                <div class="p-4 text-center">
                    <p class="text-blue-500 text-sm mb-1">วันที่เข้าฉาย: 2026-02-07</p>
                    <h3 class="text-lg font-bold text-gray-800 leading-tight">Stray Kids : The dominATE Experience</h3>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition duration-300 border border-gray-100">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x450" alt="Idolmaster" class="w-full h-[400px] object-cover">
                    <div class="absolute bottom-0 w-full bg-red-600 text-white text-center py-1 font-bold tracking-wider uppercase text-sm">
                        Advance Ticket
                    </div>
                </div>
                <div class="p-4 text-center">
                    <p class="text-blue-500 text-sm mb-1">วันที่เข้าฉาย: 2026-02-07</p>
                    <h3 class="text-lg font-bold text-gray-800 leading-tight">The Idolmaster Million Live Vol.3</h3>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition duration-300 border border-gray-100">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x450" alt="28 Days Later" class="w-full h-[400px] object-cover">
                    <div class="absolute bottom-0 w-full bg-red-600 text-white text-center py-1 font-bold tracking-wider uppercase text-sm">
                        Advance Ticket
                    </div>
                </div>
                <div class="p-4 text-center">
                    <p class="text-blue-500 text-sm mb-1">วันที่เข้าฉาย: 2026-01-31</p>
                    <h3 class="text-lg font-bold text-gray-800 leading-tight">28 Days and 28 Years Later</h3>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition duration-300 border border-gray-100">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x450" alt="Send Help" class="w-full h-[400px] object-cover">
                    <div class="absolute bottom-0 w-full bg-red-600 text-white text-center py-1 font-bold tracking-wider uppercase text-sm">
                        Advance Ticket
                    </div>
                </div>
                <div class="p-4 text-center">
                    <p class="text-blue-500 text-sm mb-1">วันที่เข้าฉาย: 2026-01-29</p>
                    <h3 class="text-lg font-bold text-gray-800 leading-tight">โปรดส่งใครมาช่วยฉันที (Send Help)</h3>
                </div>
            </div>

        </div>
    </main>

</body>
</html>