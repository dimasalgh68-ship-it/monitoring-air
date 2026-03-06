<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WATER QUALITY MONITORING SYSTEM</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { 
            font-family: 'Rajdhani', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #0a0e27;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated Grid Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(34, 211, 238, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34, 211, 238, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
            pointer-events: none;
            z-index: 0;
        }
        
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        
        /* Neon Glow Effects - Dimmed */
        .neon-cyan {
            color: #22d3ee;
            text-shadow: 0 0 10px rgba(34, 211, 238, 0.4), 0 0 20px rgba(34, 211, 238, 0.2);
        }
        
        .neon-blue {
            color: #38bdf8;
            text-shadow: 0 0 8px rgba(56, 189, 248, 0.4), 0 0 16px rgba(56, 189, 248, 0.2);
        }
        
        .neon-pink {
            color: #f472b6;
            text-shadow: 0 0 8px rgba(244, 114, 182, 0.4), 0 0 16px rgba(244, 114, 182, 0.2);
        }
        
        .neon-green {
            color: #34d399;
            text-shadow: 0 0 8px rgba(52, 211, 153, 0.4), 0 0 16px rgba(52, 211, 153, 0.2);
        }
        
        /* Tron Card */
        .tron-card {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(34, 211, 238, 0.25);
            box-shadow: 
                0 4px 20px rgba(0, 0, 0, 0.4),
                0 0 15px rgba(34, 211, 238, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .tron-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, rgba(34, 211, 238, 0.3), rgba(56, 189, 248, 0.3), rgba(244, 114, 182, 0.3), rgba(34, 211, 238, 0.3));
            background-size: 400% 400%;
            animation: borderGlow 3s ease infinite;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .tron-card:hover::before {
            opacity: 0.6;
        }
        
        .tron-card:hover {
            transform: translateY(-5px);
            border-color: rgba(56, 189, 248, 0.4);
            box-shadow: 
                0 8px 30px rgba(34, 211, 238, 0.2),
                0 0 25px rgba(34, 211, 238, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        
        @keyframes borderGlow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        /* Scan Line Effect */
        .scan-line {
            position: relative;
            overflow: hidden;
        }
        
        .scan-line::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(34, 211, 238, 0.4), transparent);
            animation: scan 3s linear infinite;
        }
        
        @keyframes scan {
            0% { transform: translateY(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(500px); opacity: 0; }
        }
        
        /* Hologram Effect */
        .hologram {
            animation: hologram 3s ease-in-out infinite;
        }
        
        @keyframes hologram {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.85; }
        }
        
        /* Pulse Animation */
        .pulse-neon {
            animation: pulseNeon 2s ease-in-out infinite;
        }
        
        @keyframes pulseNeon {
            0%, 100% { 
                box-shadow: 0 0 15px rgba(34, 211, 238, 0.3);
            }
            50% { 
                box-shadow: 0 0 25px rgba(34, 211, 238, 0.5);
            }
        }
        
        /* Digital Number */
        .digital-number {
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            letter-spacing: 2px;
        }
        
        /* Progress Bar Neon */
        .progress-neon {
            position: relative;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(34, 211, 238, 0.2);
            overflow: hidden;
        }
        
        .progress-neon::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            animation: progressShine 2s infinite;
        }
        
        @keyframes progressShine {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        .progress-neon::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: progressShine 2s infinite;
        }
        
        @keyframes progressShine {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        /* Glitch Effect */
        .glitch {
            position: relative;
        }
        
        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
        }
        
        .glitch::before {
            animation: glitch1 4s infinite;
            color: rgba(34, 211, 238, 0.5);
            z-index: -1;
        }
        
        .glitch::after {
            animation: glitch2 4s infinite;
            color: rgba(244, 114, 182, 0.5);
            z-index: -2;
        }
        
        @keyframes glitch1 {
            0%, 96%, 100% { transform: translate(0); opacity: 0; }
            97% { transform: translate(-2px, 2px); opacity: 0.7; }
            98% { transform: translate(2px, -2px); opacity: 0.7; }
        }
        
        @keyframes glitch2 {
            0%, 96%, 100% { transform: translate(0); opacity: 0; }
            97% { transform: translate(2px, -2px); opacity: 0.7; }
            98% { transform: translate(-2px, 2px); opacity: 0.7; }
        }
        
        /* Hexagon Clip Path */
        .hexagon {
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #0a0e27;
            border-left: 1px solid rgba(0, 255, 255, 0.2);
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #00ffff, #00d4ff);
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #00d4ff, #00ffff);
        }
    </style>
</head>
<body>

<div class="max-w-7xl mx-auto px-4 py-8 relative z-10">
    
    <!-- Header -->
    <div class="text-center mb-12">
        <div class="mb-8">
            <h1 class="text-7xl font-black neon-cyan digital-number mb-4  hologram" data-text="WATER MONITORING">
                WATER MONITORING
            </h1>
            <div class="flex items-center justify-center gap-4 text-xl font-bold tracking-widest">
                <span class="neon-blue">REAL-TIME</span>
                <span class="text-cyan-500">●</span>
                <span class="neon-blue">QUALITY</span>
                <span class="text-cyan-500">●</span>
                <span class="neon-blue">ANALYSIS</span>
            </div>
        </div>
        
        <div class="inline-flex items-center gap-4 tron-card px-8 py-4 rounded-full pulse-neon">
            <div class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-cyan-400"></span>
            </div>
            <span class="text-lg font-bold neon-cyan digital-number">SYSTEM ONLINE</span>
            <span class="text-cyan-400 font-semibold digital-number" id="currentDateTime">Loading...</span>
        </div>
        
        <!-- Last Update Info -->
        <div class="mt-4 text-center">
            <p class="text-sm text-cyan-300/70">
                Last Update: <span class="text-cyan-400 font-bold digital-number" id="lastUpdate">--:--:--</span>
            </p>
        </div>
    </div>

    <!-- Status Layak Minum -->
    <div class="mb-12">
        <div id="statusCard" class="tron-card rounded-none p-10 text-center scan-line" style="clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
            <div class="relative z-10">
                <div class="text-8xl mb-6 hologram" id="statusIcon">💧</div>
                <h2 class="text-5xl font-black mb-4 digital-number leading-tight" id="statusText">LOADING...</h2>
                <p class="text-xl font-semibold tracking-wider leading-relaxed" id="statusDesc">ANALYZING WATER QUALITY...</p>
                <div class="mt-8 flex justify-center gap-2">
                    <div class="w-3 h-3 bg-cyan-400 rounded-full animate-pulse"></div>
                    <div class="w-3 h-3 bg-cyan-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                    <div class="w-3 h-3 bg-cyan-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cards Sensor -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <!-- pH Card -->
        <div class="tron-card p-8 scan-line" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
            <div class="relative z-10">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <p class="text-sm font-bold neon-blue uppercase tracking-widest mb-3">pH LEVEL</p>
                        <h3 class="text-7xl font-black neon-cyan digital-number mb-4" id="ph-val">--</h3>
                        <div>
                            <span id="ph-status" class="text-sm font-bold uppercase tracking-wider px-3 py-1 rounded-sm inline-block" style="background: rgba(34, 211, 238, 0.1); border: 1px solid rgba(34, 211, 238, 0.3);">
                                CHECKING...
                            </span>
                        </div>
                    </div>
                    <div class="hexagon bg-gradient-to-br from-cyan-500 to-blue-600 p-6 w-20 h-20 flex items-center justify-center pulse-neon flex-shrink-0">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t-2 border-cyan-500/20">
                    <p class="text-sm font-bold text-cyan-300 mb-3 tracking-wider">STANDARD: 6.5 - 8.5</p>
                    <div class="h-4 progress-neon rounded-sm overflow-hidden">
                        <div id="ph-bar" class="h-full bg-gradient-to-r from-cyan-400 via-blue-500 to-cyan-400 transition-all duration-700 ease-out" style="width: 0%; box-shadow: 0 0 15px rgba(34, 211, 238, 0.5);"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TDS Card -->
        <div class="tron-card p-8 scan-line" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
            <div class="relative z-10">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <p class="text-sm font-bold neon-green uppercase tracking-widest mb-3">TDS SENSOR</p>
                        <h3 class="text-7xl font-black neon-green digital-number mb-4" id="tds-val">--</h3>
                        <div>
                            <span id="tds-status" class="text-sm font-bold uppercase tracking-wider px-3 py-1 rounded-sm inline-block" style="background: rgba(52, 211, 153, 0.1); border: 1px solid rgba(52, 211, 153, 0.3);">
                                CHECKING...
                            </span>
                        </div>
                    </div>
                    <div class="hexagon bg-gradient-to-br from-emerald-500 to-green-600 p-6 w-20 h-20 flex items-center justify-center pulse-neon flex-shrink-0">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t-2 border-emerald-500/20">
                    <p class="text-sm font-bold text-emerald-300 mb-3 tracking-wider">STANDARD: < 500 ppm</p>
                    <div class="h-4 progress-neon rounded-sm overflow-hidden">
                        <div id="tds-bar" class="h-full bg-gradient-to-r from-emerald-400 via-green-500 to-emerald-400 transition-all duration-700 ease-out" style="width: 0%; box-shadow: 0 0 15px rgba(52, 211, 153, 0.5);"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Turbidity Card -->
        <div class="tron-card p-8 scan-line" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
            <div class="relative z-10">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <p class="text-sm font-bold neon-pink uppercase tracking-widest mb-3">TURBIDITY</p>
                        <h3 class="text-7xl font-black neon-pink digital-number mb-4" id="turb-val">--</h3>
                        <div>
                            <span id="turb-status" class="text-sm font-bold uppercase tracking-wider px-3 py-1 rounded-sm inline-block" style="background: rgba(244, 114, 182, 0.1); border: 1px solid rgba(244, 114, 182, 0.3);">
                                CHECKING...
                            </span>
                        </div>
                    </div>
                    <div class="hexagon bg-gradient-to-br from-pink-500 to-purple-600 p-6 w-20 h-20 flex items-center justify-center pulse-neon flex-shrink-0">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t-2 border-pink-500/20">
                    <p class="text-sm font-bold text-pink-300 mb-3 tracking-wider">STANDARD PDAM: < 25 NTU</p>
                    <div class="h-4 progress-neon rounded-sm overflow-hidden">
                        <div id="turb-bar" class="h-full bg-gradient-to-r from-pink-400 via-purple-500 to-pink-400 transition-all duration-700 ease-out" style="width: 0%; box-shadow: 0 0 15px rgba(244, 114, 182, 0.5);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="tron-card p-10 mb-12 scan-line" style="clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-4xl font-black neon-cyan digital-number">REAL-TIME GRAPH</h2>
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse"></div>
                <span class="text-cyan-300 font-bold tracking-wider">LIVE DATA</span>
            </div>
        </div>
        <div class="relative h-96 border border-cyan-500/15 p-4" style="background: rgba(15, 23, 42, 0.4);">
            <canvas id="sensorChart"></canvas>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="tron-card overflow-hidden scan-line mb-12" style="clip-path: polygon(0 0, 100% 0, 100% 100%, 30px 100%, 0 calc(100% - 30px));">
        <div class="p-8 border-b-2 border-cyan-500/20">
            <h2 class="text-4xl font-black neon-cyan digital-number">DATA HISTORY</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead style="background: rgba(15, 23, 42, 0.6);">
                    <tr class="text-left text-sm font-bold uppercase tracking-widest border-b-2 border-cyan-500/20">
                        <th class="px-8 py-5 neon-blue">#</th>
                        <th class="px-8 py-5 neon-cyan">pH</th>
                        <th class="px-8 py-5 neon-green">TDS</th>
                        <th class="px-8 py-5 neon-pink">TURBIDITY</th>
                        <th class="px-8 py-5 neon-blue">STATUS</th>
                        <th class="px-8 py-5 neon-blue">TIMESTAMP</th>
                    </tr>
                </thead>
                <tbody id="logsTable" class="divide-y divide-cyan-500/10">
                </tbody>
            </table>
        </div>
        <div id="pagination" class="p-8 flex justify-center gap-4" style="background: rgba(15, 23, 42, 0.4);"></div>
    </div>

    <!-- Knowledge Panel -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- pH Knowledge -->
        <div class="tron-card p-6 scan-line">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-black neon-cyan digital-number">pH LEVEL</h3>
            </div>
            <div class="space-y-3 text-sm text-cyan-100">
                <p class="leading-relaxed">
                    <span class="font-bold text-cyan-300">pH</span> mengukur tingkat keasaman atau kebasaan air pada skala 0-14.
                </p>
                <div class="space-y-2">
                    <p><span class="text-red-400">• pH < 7:</span> Asam</p>
                    <p><span class="text-green-400">• pH = 7:</span> Netral</p>
                    <p><span class="text-purple-400">• pH > 7:</span> Basa</p>
                </div>
                <p class="pt-2 border-t border-cyan-500/20">
                    <span class="font-bold text-cyan-300">Standar Air Minum:</span> 6.5 - 8.5
                </p>
                <p class="text-xs text-cyan-300/70">
                    pH yang terlalu rendah dapat menyebabkan korosi, sedangkan pH tinggi dapat terasa pahit dan licin.
                </p>
            </div>
        </div>

        <!-- TDS Knowledge -->
        <div class="tron-card p-6 scan-line">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-black neon-green digital-number">TDS SENSOR</h3>
            </div>
            <div class="space-y-3 text-sm text-emerald-100">
                <p class="leading-relaxed">
                    <span class="font-bold text-emerald-300">TDS</span> (Total Dissolved Solids) mengukur jumlah total zat terlarut dalam air.
                </p>
                <div class="space-y-2">
                    <p><span class="text-green-400">• 0-300 ppm:</span> Sangat Baik</p>
                    <p><span class="text-cyan-400">• 300-600 ppm:</span> Baik</p>
                    <p><span class="text-yellow-400">• 600-900 ppm:</span> Cukup</p>
                    <p><span class="text-orange-400">• 900-1200 ppm:</span> Kurang</p>
                    <p><span class="text-red-400">• > 1200 ppm:</span> Tidak Layak</p>
                </div>
                <p class="pt-2 border-t border-emerald-500/20">
                    <span class="font-bold text-emerald-300">Standar WHO:</span> < 1000 ppm
                </p>
                <p class="text-xs text-emerald-300/70">
                    TDS tinggi dapat mempengaruhi rasa air dan mengindikasikan kontaminasi.
                </p>
            </div>
        </div>

        <!-- Turbidity Knowledge -->
        <div class="tron-card p-6 scan-line">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-black neon-pink digital-number">TURBIDITY</h3>
            </div>
            <div class="space-y-3 text-sm text-pink-100">
                <p class="leading-relaxed">
                    <span class="font-bold text-pink-300">Turbidity</span> mengukur tingkat kekeruhan air dalam satuan NTU (Nephelometric Turbidity Units).
                </p>
                <div class="space-y-2">
                    <p><span class="text-green-400">• < 5 NTU:</span> Sangat Jernih</p>
                    <p><span class="text-cyan-400">• 5-10 NTU:</span> Jernih</p>
                    <p><span class="text-purple-400">• 10-25 NTU:</span> Cukup Jernih</p>
                    <p><span class="text-yellow-400">• 25-50 NTU:</span> Agak Keruh</p>
                    <p><span class="text-orange-400">• 50-100 NTU:</span> Keruh</p>
                    <p><span class="text-red-400">• ≥ 100 NTU:</span> Sangat Keruh</p>
                </div>
                <p class="pt-2 border-t border-pink-500/20">
                    <span class="font-bold text-pink-300">Standar PDAM:</span> < 25 NTU
                </p>
                <p class="text-xs text-pink-300/70">
                    Kekeruhan tinggi dapat mengindikasikan adanya partikel tersuspensi, bakteri, atau kontaminan lain.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
let chart;
let currentPage = 1;

function tentukanStatus(ph, tds, turb) {
    const ph_ok = (ph >= 6.5 && ph <= 8.5);
    const tds_ok = (tds < 500);    // TDS dalam ppm, standar < 500 ppm
    const turb_ok = (turb < 25);   // Turbidity dalam NTU, standar PDAM < 25 NTU
    
    return (ph_ok && tds_ok && turb_ok) ? "Layak Minum" : "Tidak Layak Minum";
}

function updateStatusCard(status) {
    const card = document.getElementById('statusCard');
    const icon = document.getElementById('statusIcon');
    const text = document.getElementById('statusText');
    const desc = document.getElementById('statusDesc');
    
    if (status === "Layak Minum") {
        card.style.borderColor = "rgba(52, 211, 153, 0.3)";
        card.style.boxShadow = "0 4px 30px rgba(52, 211, 153, 0.15), 0 0 20px rgba(52, 211, 153, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.05)";
        icon.textContent = "✓";
        icon.className = "text-8xl mb-6 hologram neon-green";
        text.textContent = "SAFE TO DRINK";
        text.className = "text-5xl font-black mb-4 digital-number neon-green leading-tight";
        desc.textContent = "Water quality meets safety standards";
        desc.className = "text-xl font-semibold tracking-wider leading-relaxed text-emerald-300";
    } else {
        card.style.borderColor = "rgba(239, 68, 68, 0.3)";
        card.style.boxShadow = "0 4px 30px rgba(239, 68, 68, 0.15), 0 0 20px rgba(239, 68, 68, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.05)";
        icon.textContent = "⚠";
        icon.className = "text-8xl mb-6 hologram text-red-400";
        icon.style.textShadow = "0 0 15px rgba(239, 68, 68, 0.5), 0 0 30px rgba(239, 68, 68, 0.3)";
        text.textContent = "NOT SAFE";
        text.className = "text-5xl font-black mb-4 digital-number text-red-400 leading-tight";
        text.style.textShadow = "0 0 15px rgba(239, 68, 68, 0.5), 0 0 30px rgba(239, 68, 68, 0.3)";
        desc.textContent = "Water quality below safety standards";
        desc.className = "text-xl font-semibold tracking-wider leading-relaxed text-red-300";
    }
}

function getPhStatus(ph) {
    if (ph < 3) {
        return { text: 'SANGAT ASAM', color: '#ef4444', bg: 'rgba(239, 68, 68, 0.1)', border: 'rgba(239, 68, 68, 0.3)' };
    } else if (ph < 5) {
        return { text: 'ASAM', color: '#fb923c', bg: 'rgba(251, 146, 60, 0.1)', border: 'rgba(251, 146, 60, 0.3)' };
    } else if (ph < 6.5) {
        return { text: 'SEDIKIT ASAM', color: '#fbbf24', bg: 'rgba(251, 191, 36, 0.1)', border: 'rgba(251, 191, 36, 0.3)' };
    } else if (ph <= 7.5) {
        return { text: 'NETRAL', color: '#34d399', bg: 'rgba(52, 211, 153, 0.1)', border: 'rgba(52, 211, 153, 0.3)' };
    } else if (ph <= 9) {
        return { text: 'SEDIKIT BASA', color: '#22d3ee', bg: 'rgba(34, 211, 238, 0.1)', border: 'rgba(34, 211, 238, 0.3)' };
    } else if (ph <= 11) {
        return { text: 'BASA', color: '#a78bfa', bg: 'rgba(167, 139, 250, 0.1)', border: 'rgba(167, 139, 250, 0.3)' };
    } else {
        return { text: 'SANGAT BASA', color: '#c084fc', bg: 'rgba(192, 132, 252, 0.1)', border: 'rgba(192, 132, 252, 0.3)' };
    }
}

function getTdsStatus(tds) {
    // TDS dalam ppm (parts per million)
    if (tds < 50) {
        return { text: 'SANGAT MURNI', color: '#34d399', bg: 'rgba(52, 211, 153, 0.1)', border: 'rgba(52, 211, 153, 0.3)' };
    } else if (tds < 150) {
        return { text: 'MURNI', color: '#22d3ee', bg: 'rgba(34, 211, 238, 0.1)', border: 'rgba(34, 211, 238, 0.3)' };
    } else if (tds < 300) {
        return { text: 'BAIK', color: '#a78bfa', bg: 'rgba(167, 139, 250, 0.1)', border: 'rgba(167, 139, 250, 0.3)' };
    } else if (tds < 500) {
        return { text: 'CUKUP', color: '#fbbf24', bg: 'rgba(251, 191, 36, 0.1)', border: 'rgba(251, 191, 36, 0.3)' };
    } else if (tds < 1000) {
        return { text: 'TINGGI', color: '#fb923c', bg: 'rgba(251, 146, 60, 0.1)', border: 'rgba(251, 146, 60, 0.3)' };
    } else {
        return { text: 'SANGAT TINGGI', color: '#ef4444', bg: 'rgba(239, 68, 68, 0.1)', border: 'rgba(239, 68, 68, 0.3)' };
    }
}

function getTurbidityStatus(turb) {
    // Turbidity dalam NTU (Maksimal 100 NTU)
    if (turb < 5) {
        return { text: 'SANGAT JERNIH', color: '#34d399', bg: 'rgba(52, 211, 153, 0.1)', border: 'rgba(52, 211, 153, 0.3)' };
    } else if (turb < 10) {
        return { text: 'JERNIH', color: '#22d3ee', bg: 'rgba(34, 211, 238, 0.1)', border: 'rgba(34, 211, 238, 0.3)' };
    } else if (turb < 25) {
        return { text: 'CUKUP JERNIH', color: '#a78bfa', bg: 'rgba(167, 139, 250, 0.1)', border: 'rgba(167, 139, 250, 0.3)' };
    } else if (turb < 50) {
        return { text: 'AGAK KERUH', color: '#fbbf24', bg: 'rgba(251, 191, 36, 0.1)', border: 'rgba(251, 191, 36, 0.3)' };
    } else if (turb < 100) {
        return { text: 'KERUH', color: '#fb923c', bg: 'rgba(251, 146, 60, 0.1)', border: 'rgba(251, 146, 60, 0.3)' };
    } else {
        return { text: 'SANGAT KERUH', color: '#ef4444', bg: 'rgba(239, 68, 68, 0.1)', border: 'rgba(239, 68, 68, 0.3)' };
    }
}

function updateUI(data) {
    const current = data.current || {};
    const ph = current.ph || 0;
    const tds = current.tds || 0;
    const turb = current.turbidity || 0;
    const status = current.status || tentukanStatus(ph, tds, turb);
    
    document.getElementById('ph-val').textContent = ph.toFixed(2);
    document.getElementById('tds-val').textContent = tds.toFixed(0);  // TDS dalam ppm (integer)
    
    // Handle turbidity dengan error checking
    if (turb < 0) {
        document.getElementById('turb-val').textContent = "ERR";
        document.getElementById('turb-status').textContent = "SENSOR ERROR";
        document.getElementById('turb-status').style.color = "#ef4444";
        document.getElementById('turb-status').style.background = "rgba(239, 68, 68, 0.1)";
        document.getElementById('turb-status').style.border = "1px solid rgba(239, 68, 68, 0.3)";
    } else {
        document.getElementById('turb-val').textContent = turb.toFixed(1);  // Turbidity dalam NTU (1 desimal)
        
        // Update turbidity status
        const turbStatus = getTurbidityStatus(turb);
        const turbStatusEl = document.getElementById('turb-status');
        turbStatusEl.textContent = turbStatus.text;
        turbStatusEl.style.color = turbStatus.color;
        turbStatusEl.style.background = turbStatus.bg;
        turbStatusEl.style.border = `1px solid ${turbStatus.border}`;
        turbStatusEl.style.textShadow = `0 0 8px ${turbStatus.color}40`;
    }
    
    // Update pH status
    const phStatus = getPhStatus(ph);
    const phStatusEl = document.getElementById('ph-status');
    phStatusEl.textContent = phStatus.text;
    phStatusEl.style.color = phStatus.color;
    phStatusEl.style.background = phStatus.bg;
    phStatusEl.style.border = `1px solid ${phStatus.border}`;
    phStatusEl.style.textShadow = `0 0 8px ${phStatus.color}40`;
    
    // Update TDS status
    const tdsStatus = getTdsStatus(tds);
    const tdsStatusEl = document.getElementById('tds-status');
    tdsStatusEl.textContent = tdsStatus.text;
    tdsStatusEl.style.color = tdsStatus.color;
    tdsStatusEl.style.background = tdsStatus.bg;
    tdsStatusEl.style.border = `1px solid ${tdsStatus.border}`;
    tdsStatusEl.style.textShadow = `0 0 8px ${tdsStatus.color}40`;
    
    // Update progress bars
    const phPercent = Math.min((ph / 14) * 100, 100);
    const tdsPercent = Math.min((tds / 1000) * 100, 100);  // Max 1000 ppm
    const turbPercent = turb < 0 ? 0 : Math.min((turb / 100) * 100, 100);  // Max 100 NTU
    
    document.getElementById('ph-bar').style.width = phPercent + '%';
    document.getElementById('tds-bar').style.width = tdsPercent + '%';
    document.getElementById('turb-bar').style.width = turbPercent + '%';
    
    updateStatusCard(status);
}

function initChart(labels, phData, tdsData, turbData) {
    const ctx = document.getElementById('sensorChart').getContext('2d');
    
    chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'pH',
                    data: phData,
                    borderColor: '#00ffff',
                    backgroundColor: 'rgba(0, 255, 255, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointHoverRadius: 10,
                    pointBackgroundColor: '#00ffff',
                    pointBorderColor: '#0a0e27',
                    pointBorderWidth: 2,
                    borderWidth: 3,
                    pointHoverBackgroundColor: '#00ffff',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 3
                },
                {
                    label: 'TDS',
                    data: tdsData,
                    borderColor: '#00ff00',
                    backgroundColor: 'rgba(0, 255, 0, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointHoverRadius: 10,
                    pointBackgroundColor: '#00ff00',
                    pointBorderColor: '#0a0e27',
                    pointBorderWidth: 2,
                    borderWidth: 3,
                    pointHoverBackgroundColor: '#00ff00',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 3
                },
                {
                    label: 'Turbidity',
                    data: turbData,
                    borderColor: '#ff00ff',
                    backgroundColor: 'rgba(255, 0, 255, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointHoverRadius: 10,
                    pointBackgroundColor: '#ff00ff',
                    pointBorderColor: '#0a0e27',
                    pointBorderWidth: 2,
                    borderWidth: 3,
                    pointHoverBackgroundColor: '#ff00ff',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { 
                    position: 'top',
                    labels: {
                        font: { size: 16, weight: 'bold', family: 'Orbitron' },
                        padding: 20,
                        color: '#00ffff',
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(10, 14, 39, 0.95)',
                    padding: 16,
                    titleFont: { size: 16, weight: 'bold', family: 'Orbitron' },
                    bodyFont: { size: 14, family: 'Rajdhani' },
                    cornerRadius: 0,
                    displayColors: true,
                    borderColor: 'rgba(0, 255, 255, 0.5)',
                    borderWidth: 2,
                    titleColor: '#00ffff',
                    bodyColor: '#fff'
                }
            },
            scales: {
                y: { 
                    grid: { 
                        color: 'rgba(0, 255, 255, 0.1)',
                        lineWidth: 1
                    },
                    ticks: { 
                        font: { size: 14, weight: 'bold', family: 'Orbitron' },
                        color: '#00ffff'
                    },
                    border: {
                        color: 'rgba(0, 255, 255, 0.3)'
                    }
                },
                x: { 
                    grid: { 
                        color: 'rgba(0, 255, 255, 0.05)',
                        lineWidth: 1
                    },
                    ticks: { 
                        font: { size: 12, weight: 'bold', family: 'Rajdhani' },
                        color: '#00d4ff'
                    },
                    border: {
                        color: 'rgba(0, 255, 255, 0.3)'
                    }
                }
            }
        }
    });
}

async function fetchData() {
    try {
        const response = await fetch('/monitoring/data');
        const data = await response.json();

        updateUI(data);

        if (!chart && data.labels.length > 0) {
            initChart(data.labels, data.ph, data.tds, data.turbidity);
        } else if (chart && data.labels.length > 0) {
            chart.data.labels = data.labels;
            chart.data.datasets[0].data = data.ph;
            chart.data.datasets[1].data = data.tds;
            chart.data.datasets[2].data = data.turbidity;
            chart.update('none');
        }
    } catch (e) {
        console.error("Error fetching data:", e);
    }
}

async function loadLogs(page = 1) {
    currentPage = page;
    const response = await fetch(`/monitoring/logs?page=${page}`);
    const result = await response.json();

    let html = '';
    result.data.forEach((log, i) => {
        const status = log.status || tentukanStatus(log.ph || 0, log.tds || 0, log.turbidity || 0);
        const statusClass = status === "Layak Minum" 
            ? "neon-green" 
            : "text-red-400";
        const statusText = status === "Layak Minum" ? "SAFE" : "UNSAFE";
        const statusStyle = status === "Layak Minum" 
            ? "border: 1px solid rgba(52, 211, 153, 0.3); box-shadow: 0 0 10px rgba(52, 211, 153, 0.3);" 
            : "border: 1px solid rgba(239, 68, 68, 0.3); box-shadow: 0 0 10px rgba(239, 68, 68, 0.3);";
        
        // Format timestamp to readable date/time
        const timestamp = log.timestamp || 0;
        const date = new Date(timestamp * 1000);
        const dateStr = date.toLocaleDateString('id-ID', { 
            day: '2-digit', 
            month: 'short', 
            year: 'numeric' 
        });
        const timeStr = date.toLocaleTimeString('id-ID', { 
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit',
            hour12: false 
        });
        
        html += `
            <tr class="hover:bg-cyan-500/5 transition-all duration-200 border-b border-cyan-500/10">
                <td class="px-8 py-5 font-bold text-cyan-300 digital-number">#${((page-1)*5) + i + 1}</td>
                <td class="px-8 py-5 font-black neon-cyan text-xl digital-number">${(log.ph || 0).toFixed(2)}</td>
                <td class="px-8 py-5 font-black neon-green text-xl digital-number">${(log.tds || 0).toFixed(2)}</td>
                <td class="px-8 py-5 font-black neon-pink text-xl digital-number">${(log.turbidity || 0).toFixed(2)}</td>
                <td class="px-8 py-5">
                    <span class="px-4 py-2 ${statusClass} text-xs font-black uppercase tracking-widest digital-number inline-block" style="${statusStyle} background: rgba(15, 23, 42, 0.8);">
                        ${statusText}
                    </span>
                </td>
                <td class="px-8 py-5 text-cyan-300 font-bold digital-number">
                    <div class="text-sm">${dateStr}</div>
                    <div class="text-xs text-cyan-400/70">${timeStr}</div>
                </td>
            </tr>
        `;
    });
    document.getElementById('logsTable').innerHTML = html;

    // Pagination
    let totalPages = Math.ceil(result.total / result.perPage);
    let pgHtml = '';
    for (let i = 1; i <= Math.min(totalPages, 5); i++) {
        const activeClass = i === currentPage 
            ? 'tron-card neon-cyan pulse-neon' 
            : 'text-cyan-400 hover:text-cyan-300';
        const activeStyle = i === currentPage 
            ? 'background: rgba(34, 211, 238, 0.1);' 
            : 'background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(34, 211, 238, 0.2);';
        pgHtml += `
            <button onclick="loadLogs(${i})" 
                class="w-14 h-14 transition-all duration-300 ${activeClass} font-black text-lg digital-number"
                style="${activeStyle}">
                ${i}
            </button>
        `;
    }
    document.getElementById('pagination').innerHTML = pgHtml;
}

function updateDateTime() {
    const now = new Date();
    
    // Format: Senin, 4 Maret 2026 | 14:30:45
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
    };
    
    const dateTimeStr = now.toLocaleDateString('id-ID', options);
    document.getElementById('currentDateTime').textContent = dateTimeStr;
}

function updateLastUpdate() {
    const now = new Date();
    const timeStr = now.toLocaleTimeString('id-ID', { hour12: false });
    document.getElementById('lastUpdate').textContent = timeStr;
}

async function start() {
    await fetchData();
    await loadLogs();
    updateDateTime();
    updateLastUpdate();
    
    // Update datetime setiap detik
    setInterval(() => {
        updateDateTime();
    }, 1000);
    
    // Update data setiap 2 detik
    setInterval(async () => {
        await fetchData();
        if (currentPage === 1) await loadLogs(1);
        updateLastUpdate();
    }, 2000);
}

start();
</script>
</body>
</html>
