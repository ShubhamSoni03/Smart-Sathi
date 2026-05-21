@extends('dashboard.layout')

@section('title', 'My Crops — Crop Guidance')

@section('content')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crop Profit Estimator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap');

        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --secondary: #06b6d4;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        h1, h2, h3 {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
        }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f4c3a 100%);
            min-height: 100vh;
            color: #1f2937;
        }

        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(31, 41, 55, 0.1);
        }

        .gradient-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        input, select {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        input:focus, select:focus {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(16, 185, 129, 0.3);
        }

        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(31, 41, 55, 0.15);
        }

        .spinner {
            border: 3px solid rgba(16, 185, 129, 0.1);
            border-top: 3px solid var(--primary);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 32px;
        }

        .text-muted {
            color: #6b7280;
        }

        .grid-responsive {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
        }

        @media (min-width: 1024px) {
            .grid-responsive {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .grid-responsive {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .grid-responsive {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .section-title {
                font-size: 24px;
            }

            .sticky {
                position: static !important;
            }
        }
    </style>
</head>
<body class="py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="mb-12 text-center">
            <h1 class="section-title gradient-text">🌾 Crop Profit Estimator</h1>
            <p class="text-muted text-lg">Calculate your farming profit with AI-powered market insights</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <div class="glass card-hover rounded-2xl p-8 lg:sticky lg:top-8">
                    <h2 class="text-xl font-bold mb-6 text-gray-900">Crop Details</h2>
                    
                    <form id="estimatorForm" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Select Crop</label>
                            <select name="crop" id="crop" required class="w-full glass rounded-lg px-4 py-3 focus:outline-none border-0">
                                <option value="">Choose a crop...</option>
                                @foreach($crops as $crop)
                                    <option value="{{ $crop }}">{{ ucfirst($crop) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Area (Acres)</label>
                            <input 
                                type="number" 
                                name="area" 
                                id="area" 
                                step="0.1" 
                                min="0.1" 
                                placeholder="e.g., 5" 
                                required 
                                class="w-full glass rounded-lg px-4 py-3 focus:outline-none border-0"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Seed Cost (₹)</label>
                            <input 
                                type="number" 
                                name="seed_cost" 
                                id="seed_cost" 
                                step="100" 
                                min="0" 
                                placeholder="e.g., 5000" 
                                required 
                                class="w-full glass rounded-lg px-4 py-3 focus:outline-none border-0"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Fertilizer Cost (₹)</label>
                            <input 
                                type="number" 
                                name="fertilizer_cost" 
                                id="fertilizer_cost" 
                                step="100" 
                                min="0" 
                                placeholder="e.g., 8000" 
                                required 
                                class="w-full glass rounded-lg px-4 py-3 focus:outline-none border-0"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Labor Cost (₹)</label>
                            <input 
                                type="number" 
                                name="labor_cost" 
                                id="labor_cost" 
                                step="100" 
                                min="0" 
                                placeholder="e.g., 12000" 
                                required 
                                class="w-full glass rounded-lg px-4 py-3 focus:outline-none border-0"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Weather Condition</label>
                            <select name="weather" id="weather" class="w-full glass rounded-lg px-4 py-3 focus:outline-none border-0">
                                <option value="">No adjustment</option>
                                <option value="poor">Poor (-25%)</option>
                                <option value="bad">Bad (-15%)</option>
                                <option value="good">Good (+10%)</option>
                                <option value="excellent">Excellent (+20%)</option>
                            </select>
                        </div>

                        <button 
                            type="submit" 
                            id="calculateBtn" 
                            class="w-full btn-primary rounded-lg py-3 font-semibold text-white flex items-center justify-center gap-2 mt-6"
                        >
                            <span id="btnText">Calculate Profit</span>
                            <span id="spinner" class="hidden spinner"></span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div id="resultsContainer" class="hidden">
                    <div class="mb-8">
                        <div class="glass card-hover rounded-2xl p-8 gradient-primary text-white animate-fade-in">
                            <p class="text-sm font-semibold opacity-90 mb-2">NET PROFIT</p>
                            <h3 id="profitAmount" class="text-4xl font-bold mb-4">₹0</h3>
                            <div class="flex items-center justify-between">
                                <span id="profitStatus" class="text-sm font-semibold">Calculating...</span>
                                <span id="profitMargin" class="text-lg font-bold opacity-90">0%</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid-responsive">
                        <div class="glass card-hover rounded-2xl p-6 animate-fade-in">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Yield</p>
                                    <p id="yieldValue" class="text-3xl font-bold text-gray-900 mt-2">0</p>
                                </div>
                                <span class="text-3xl">📊</span>
                            </div>
                            <p class="text-sm text-gray-600">Quintals</p>
                        </div>

                        <div class="glass card-hover rounded-2xl p-6 animate-fade-in">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Revenue</p>
                                    <p id="revenueValue" class="text-3xl font-bold text-gray-900 mt-2">₹0</p>
                                </div>
                                <span class="text-3xl">💰</span>
                            </div>
                            <p class="text-sm text-gray-600">Selling Price × Yield</p>
                        </div>

                        <div class="glass card-hover rounded-2xl p-6 animate-fade-in">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Investment</p>
                                    <p id="investmentValue" class="text-3xl font-bold text-gray-900 mt-2">₹0</p>
                                </div>
                                <span class="text-3xl">💸</span>
                            </div>
                            <p class="text-sm text-gray-600">Total Costs</p>
                        </div>

                        <div class="glass card-hover rounded-2xl p-6 animate-fade-in">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Mandi Price</p>
                                    <p id="mandiPrice" class="text-3xl font-bold text-gray-900 mt-2">₹0</p>
                                </div>
                                <span class="text-3xl">📈</span>
                            </div>
                            <p class="text-sm text-gray-600">Per Quintal</p>
                        </div>

                        <div class="glass card-hover rounded-2xl p-6 animate-fade-in">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Profit Margin</p>
                                    <p id="marginPercentage" class="text-3xl font-bold text-gray-900 mt-2">0%</p>
                                </div>
                                <span class="text-3xl">📊</span>
                            </div>
                            <p class="text-sm text-gray-600">Profit / Revenue</p>
                        </div>
                    </div>

                    <div class="mt-8 glass rounded-2xl p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Cost Breakdown</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                                <span class="text-gray-600">Seed Cost</span>
                                <span id="breakdownSeed" class="font-semibold text-gray-900">₹0</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                                <span class="text-gray-600">Fertilizer Cost</span>
                                <span id="breakdownFertilizer" class="font-semibold text-gray-900">₹0</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Labor Cost</span>
                                <span id="breakdownLabor" class="font-semibold text-gray-900">₹0</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="emptyState" class="glass rounded-2xl p-12 text-center">
                    <p class="text-4xl mb-4">📋</p>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Ready to Calculate?</h3>
                    <p class="text-gray-600">Fill in the crop details on the left and click "Calculate Profit" to see your analysis</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('estimatorForm');
        const calculateBtn = document.getElementById('calculateBtn');
        const spinner = document.getElementById('spinner');
        const btnText = document.getElementById('btnText');
        const resultsContainer = document.getElementById('resultsContainer');
        const emptyState = document.getElementById('emptyState');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            await calculateProfit();
        });

        async function calculateProfit() {
            if (!form.checkValidity()) {
                alert('Please fill all required fields');
                return;
            }

            calculateBtn.disabled = true;
            spinner.classList.remove('hidden');
            btnText.textContent = 'Calculating...';

            const formData = new FormData(form);

            try {
                const response = await fetch("{{ route('crop-estimator.calculate') }}", {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });

                const result = await response.json();

                if (result.success) {
                    displayResults(result.data);
                    emptyState.classList.add('hidden');
                    resultsContainer.classList.remove('hidden');
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            } finally {
                calculateBtn.disabled = false;
                spinner.classList.add('hidden');
                btnText.textContent = 'Calculate Profit';
            }
        }

        function displayResults(data) {
            const formatCurrency = (value) => new Intl.NumberFormat('en-IN', {
                style: 'currency',
                currency: 'INR'
            }).format(value);

            const formatNumber = (value) => new Intl.NumberFormat('en-IN').format(Math.round(value));

            document.getElementById('profitAmount').textContent = formatCurrency(data.profit);
            document.getElementById('profitStatus').textContent = data.is_profitable ? '✅ PROFITABLE' : '❌ LOSS';
            document.getElementById('profitMargin').textContent = Math.abs(data.profit_margin) + '%';

            document.getElementById('yieldValue').textContent = formatNumber(data.total_yield);
            document.getElementById('revenueValue').textContent = formatCurrency(data.revenue);
            document.getElementById('investmentValue').textContent = formatCurrency(data.investment);
            document.getElementById('mandiPrice').textContent = formatCurrency(data.mandi_price);
            document.getElementById('marginPercentage').textContent = data.profit_margin + '%';

            document.getElementById('breakdownSeed').textContent = formatCurrency(data.seed_cost);
            document.getElementById('breakdownFertilizer').textContent = formatCurrency(data.fertilizer_cost);
            document.getElementById('breakdownLabor').textContent = formatCurrency(data.labor_cost);

            resultsContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    </script>
</body>
</html>