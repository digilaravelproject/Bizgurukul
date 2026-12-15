@extends('layouts.admin')

@section('content')
    <div x-data="dashboard()" x-init="init()" class="space-y-8 font-sans text-mainText">

        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row justify-between items-end gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-mainText">Dashboard Overview</h1>
                <p class="text-mutedText mt-1 text-sm">Welcome back, <span
                        class="text-primary">{{ Auth::user()->roles->first()->name ?? 'User' }}</span>. Here's what's
                    happening today.</p>
            </div>
            <div class="flex items-center gap-3 bg-white p-1.5 rounded-xl border border-primary/10 shadow-sm">
                <span class="text-xs font-medium text-mutedText px-3" x-text="'Last updated: ' + lastUpdated"></span>
                <button @click="fetchStats()" class="p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        :class="{ 'animate-spin': loading }">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                        </path>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Key Metrics Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            @can('manage-transactions')
                {{-- Revenue Card --}}
                <div
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-primary/5 rounded-full group-hover:bg-primary/10 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-primary/10 rounded-lg text-primary">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex items-center gap-1 text-xs font-bold px-2 py-1 rounded-full"
                                :class="stats.revenue_growth >= 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">
                                <span x-text="stats.revenue_growth >= 0 ? '+' : ''"></span>
                                <span x-text="stats.revenue_growth"></span>%
                            </div>
                        </div>
                        <p class="text-sm font-medium text-mutedText">Total Revenue</p>
                        <h3 class="text-2xl font-bold text-mainText mt-1" x-text="formatCurrency(stats.total_revenue)"></h3>
                    </div>
                </div>
            @endcan

            {{-- Active Students --}}
            <div
                class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-secondary/5 rounded-full group-hover:bg-secondary/10 transition-colors">
                </div>
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 bg-secondary/10 rounded-lg text-secondary">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded-full bg-primary/10 text-primary">
                            +<span x-text="stats.new_users_today"></span> New
                        </span>
                    </div>
                    <p class="text-sm font-medium text-mutedText">Total Students</p>
                    <h3 class="text-2xl font-bold text-mainText mt-1" x-text="stats.total_users"></h3>
                </div>
            </div>

            {{-- Courses --}}
            <div
                class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:bg-blue-100 transition-colors">
                </div>
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded-full bg-blue-50 text-blue-600">
                            <span x-text="stats.active_courses"></span> Active
                        </span>
                    </div>
                    <p class="text-sm font-medium text-mutedText">Total Courses</p>
                    <h3 class="text-2xl font-bold text-mainText mt-1" x-text="stats.total_courses"></h3>
                </div>
            </div>

            @can('manage-transactions')
                {{-- Commissions --}}
                <div
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-orange-50 rounded-full group-hover:bg-orange-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-orange-50 rounded-lg text-orange-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                            </div>
                            <span class="text-xs font-bold px-2 py-1 rounded-full bg-orange-100 text-orange-700">
                                Pending
                            </span>
                        </div>
                        <p class="text-sm font-medium text-mutedText">Pending Payouts</p>
                        <h3 class="text-2xl font-bold text-mainText mt-1" x-text="formatCurrency(stats.pending_commission)">
                        </h3>
                    </div>
                </div>
            @endcan
        </div>

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{-- PROFIT CARDS (Today / 7 Days / 30 Days / All Time) --}}
        {{-- Formula: Revenue − GST(18%) − Affiliate Commission − GW(2%) --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        @can('manage-transactions')
            <div class="flex flex-wrap items-center justify-between gap-3 mt-6 mb-3">
                <div class="text-xs font-semibold text-mutedText uppercase tracking-wider">
                    Profit Overview
                </div>
                <div class="flex items-center gap-2">
                    <label for="dashboard-date-picker" class="text-xs font-medium text-mutedText">Check Date:</label>
                    <div class="relative">
                        <input id="dashboard-date-picker" type="text" placeholder="Select date..." readonly
                            class="text-xs rounded-xl border border-primary/20 bg-surface pl-8 pr-3 py-1.5 w-36 text-mainText font-medium shadow-sm cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary/30" />
                        <svg class="w-3.5 h-3.5 text-primary absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <template x-if="customDateStats">
                        <div class="flex items-center gap-3 text-xs bg-surface border border-primary/15 rounded-xl px-3 py-1.5 shadow-sm">
                            <span class="text-mutedText">Net: <strong class="text-emerald-600" x-text="formatCurrency(customDateStats.profit)"></strong></span>
                            <span class="text-mutedText">Rev: <strong class="text-mainText" x-text="formatCurrency(customDateStats.revenue)"></strong></span>
                            <button type="button" @click="selectedDate = ''; customDateStats = null; if (window.dashboardDatePicker) window.dashboardDatePicker.clear();" class="text-mutedText hover:text-mainText font-bold">&times;</button>
                        </div>
                    </template>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                {{-- Today Profit --}}
                <div
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-emerald-500/10 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-50 rounded-full group-hover:bg-emerald-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-3">
                            <div class="p-2 bg-emerald-50 rounded-lg text-emerald-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded-full bg-emerald-100 text-emerald-700">Net</span>
                        </div>
                        {{-- <p class="text-xs font-semibold text-mutedText uppercase tracking-wider">Today Profit</p> --}}
                        <h3 class="text-2xl font-bold text-emerald-600 mt-1" x-text="formatCurrency(stats.today_profit)"></h3>
                        <p class="text-xs text-mutedText mt-1">
                            Yesterday Net: <span class="font-semibold text-mainText" x-text="formatCurrency(stats.yesterday_profit)"></span>
                        </p>
                        {{-- <p class="text-[10px] text-mutedText mt-2 leading-relaxed">After GST · Commission · 2% GW</p> --}}
                    </div>
                </div>

                {{-- 7 Days Profit --}}
                <div
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-blue-500/10 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:bg-blue-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-3">
                            <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded-full bg-blue-100 text-blue-700">Net</span>
                        </div>
                        {{-- <p class="text-xs font-semibold text-mutedText uppercase tracking-wider">7 Days Profit</p> --}}
                        <h3 class="text-2xl font-bold text-blue-600 mt-1" x-text="formatCurrency(stats.seven_days_profit)">
                        </h3>
                        {{-- <p class="text-[10px] text-mutedText mt-2 leading-relaxed">After GST · Commission · 2% GW</p> --}}
                    </div>
                </div>

                {{-- 30 Days Profit --}}
                <div
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-violet-500/10 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-violet-50 rounded-full group-hover:bg-violet-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-3">
                            <div class="p-2 bg-violet-50 rounded-lg text-violet-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded-full bg-violet-100 text-violet-700">Net</span>
                        </div>
                        {{-- <p class="text-xs font-semibold text-mutedText uppercase tracking-wider">30 Days Profit</p> --}}
                        <h3 class="text-2xl font-bold text-violet-600 mt-1" x-text="formatCurrency(stats.thirty_days_profit)">
                        </h3>
                        {{-- <p class="text-[10px] text-mutedText mt-2 leading-relaxed">After GST · Commission · 2% GW</p> --}}
                    </div>
                </div>

                {{-- All Time Profit --}}
                <div
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-amber-500/10 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-amber-50 rounded-full group-hover:bg-amber-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-3">
                            <div class="p-2 bg-amber-50 rounded-lg text-amber-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded-full bg-amber-100 text-amber-700">Net</span>
                        </div>
                        {{-- <p class="text-xs font-semibold text-mutedText uppercase tracking-wider">All Time Profit</p> --}}
                        <h3 class="text-2xl font-bold text-amber-600 mt-1" x-text="formatCurrency(stats.all_time_profit)">
                        </h3>
                        {{-- <p class="text-[10px] text-mutedText mt-2 leading-relaxed">After GST · Commission · 2% GW</p> --}}
                    </div>
                </div>

            </div>
        @endcan

        {{-- Revenue Metrics Grid (Today, 7 Days, 30 Days, All Time) --}}
        {{-- HIDDEN: Remove the style attribute below to re-enable this section --}}
        @can('manage-transactions')
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                {{-- Today Revenue Card --}}
                <div
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full group-hover:bg-green-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <p class="text-sm font-medium text-mutedText">Today Revenue</p>
                        <h3 class="text-2xl font-bold text-mainText mt-1" x-text="formatCurrency(stats.today_revenue)"></h3>
                        <p class="text-xs text-mutedText mt-1">
                            Yesterday: <span class="font-semibold text-mainText" x-text="formatCurrency(stats.yesterday_revenue)"></span>
                        </p>
                    </div>
                </div>

                {{-- 7 Days Revenue Card --}}
                <div
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:bg-blue-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <p class="text-sm font-medium text-mutedText">7 Days Revenue</p>
                        <h3 class="text-2xl font-bold text-mainText mt-1" x-text="formatCurrency(stats.seven_days_revenue)">
                        </h3>
                    </div>
                </div>

                {{-- 30 Days Revenue Card --}}
                <div
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full group-hover:bg-purple-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <p class="text-sm font-medium text-mutedText">30 Days Revenue</p>
                        <h3 class="text-2xl font-bold text-mainText mt-1" x-text="formatCurrency(stats.thirty_days_revenue)">
                        </h3>
                    </div>
                </div>

                {{-- All Time Revenue Card --}}
                <div
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-orange-50 rounded-full group-hover:bg-orange-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <p class="text-sm font-medium text-mutedText">All Time Revenue</p>
                        <h3 class="text-2xl font-bold text-mainText mt-1" x-text="formatCurrency(stats.all_time_revenue)">
                        </h3>
                    </div>
                </div>
            </div>
        @endcan

        @can('manage-transactions')
            {{-- Payout Metrics Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6 mb-6">
                {{-- Hold Earnings --}}
                <div @click="openPayoutModal('hold')"
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300 cursor-pointer">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-red-50 rounded-full group-hover:bg-red-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-red-50 rounded-lg text-red-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </div>
                            <span class="text-xs font-bold px-2 py-1 rounded-full bg-red-100 text-red-700">
                                Hold
                            </span>
                        </div>
                        <p class="text-sm font-medium text-mutedText">Hold Earnings</p>
                        <h3 class="text-2xl font-bold text-mainText mt-1" x-text="formatCurrency(stats.total_hold_commission)">
                        </h3>
                    </div>
                </div>

                {{-- Available Payout --}}
                <div @click="openPayoutModal('available')"
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300 cursor-pointer">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full group-hover:bg-green-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-green-50 rounded-lg text-green-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </div>
                            <span class="text-xs font-bold px-2 py-1 rounded-full bg-green-100 text-green-700">
                                Available
                            </span>
                        </div>
                        <p class="text-sm font-medium text-mutedText">Available Payout</p>
                        <h3 class="text-2xl font-bold text-mainText mt-1" x-text="formatCurrency(stats.total_available_commission)"></h3>
                    </div>
                </div>

                {{-- Paid Payout --}}
                <div @click="openPayoutModal('paid')"
                    class="bg-surface rounded-2xl p-6 shadow-sm border border-primary/5 relative overflow-hidden group hover:shadow-md transition-all duration-300 cursor-pointer">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:bg-blue-100 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                    </path>
                                </svg>
                            </div>
                            <span class="text-xs font-bold px-2 py-1 rounded-full bg-blue-100 text-blue-700">
                                Paid
                            </span>
                        </div>
                        <p class="text-sm font-medium text-mutedText">Paid Payout</p>
                        <h3 class="text-2xl font-bold text-mainText mt-1" x-text="formatCurrency(stats.total_paid_commission)"></h3>
                    </div>
                </div>
            </div>
        @endcan

        {{-- Main Content Split --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Left Column (Chart & Top Courses) --}}
            <div class="lg:col-span-2 space-y-8">

                @can('manage-transactions')
                    {{-- Chart Section --}}
                    <div class="bg-surface p-6 rounded-2xl shadow-sm border border-primary/10">
                        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-mainText">Revenue Analytics</h3>
                                <p class="text-sm text-mutedText">Financial performance over time.</p>
                            </div>
                            <div class="flex bg-navy p-1 rounded-xl">
                                <button @click="period = 'week'; selectedMonth = null; fetchStats()" :class="period === 'week' ? 'bg-primary text-white shadow-lg shadow-primary/30' :
                                                'text-mutedText hover:text-mainText'"
                                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all">Week</button>
                                <button @click="period = 'month'; selectedMonth = null; fetchStats()" :class="period === 'month' ? 'bg-primary text-white shadow-lg shadow-primary/30' :
                                                'text-mutedText hover:text-mainText'"
                                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all">Month</button>
                                <button @click="period = '6months'; selectedMonth = null; fetchStats()" :class="period === '6months' ? 'bg-primary text-white shadow-lg shadow-primary/30' :
                                                'text-mutedText hover:text-mainText'"
                                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all">6 Months</button>
                                <button @click="period = 'lifetime'; selectedMonth = null; fetchStats()" :class="period === 'lifetime' ? 'bg-primary text-white shadow-lg shadow-primary/30' :
                                                'text-mutedText hover:text-mainText'"
                                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all">Lifetime</button>
                            </div>
                        </div>

                        {{-- 6-Months Drilldown Month Selector --}}
                        <div x-show="period === '6months' && availableMonths.length > 0" x-transition class="flex items-center gap-1.5 mb-4 overflow-x-auto hide-scrollbar pb-1">
                            <span class="text-[10px] font-bold uppercase text-mutedText shrink-0 mr-1 flex items-center gap-1">
                                <i class="fas fa-calendar-alt text-primary/70"></i> Select Month:
                            </span>
                            <button 
                                @click="selectAdminMonth(null)" 
                                :class="!selectedMonth ? 'bg-primary text-white shadow-sm' : 'bg-navy text-mutedText hover:text-mainText'"
                                class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all shrink-0">
                                All 6 Months
                            </button>
                            <template x-for="m in availableMonths" :key="m.key">
                                <button 
                                    @click="selectAdminMonth(m.key)" 
                                    :class="selectedMonth === m.key ? 'bg-primary text-white shadow-sm' : 'bg-navy text-mutedText hover:text-mainText'"
                                    class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all shrink-0"
                                    x-text="m.label">
                                </button>
                            </template>
                        </div>

                        <div class="relative h-80 w-full">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                @endcan

                {{-- Bundle Revenue Distribution --}}
                <div class="bg-surface p-6 rounded-2xl shadow-sm border border-primary/10">
                    <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-mainText">Bundle Sales Analysis</h3>
                            <p class="text-sm text-mutedText">Market share by bundle performance.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        {{-- Chart Container --}}
                        <div class="relative h-64 flex items-center justify-center">
                            <canvas id="bundleChart"></canvas>
                            {{-- Center Text overlay for Total Sales --}}
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-2xl font-black text-mainText"
                                    x-text="stats.bundle_stats ? stats.bundle_stats.reduce((acc, b) => acc + b.sales_count, 0) : 0"></span>
                                <span class="text-[10px] uppercase font-bold text-mutedText tracking-widest">Total
                                    Units</span>
                            </div>
                        </div>

                        {{-- Metrics List --}}
                        <div class="space-y-2">
                            <template x-for="(bundle, index) in stats.bundle_stats" :key="bundle.id">
                                <div
                                    class="flex items-center justify-between p-3 rounded-xl hover:bg-primary/5 transition-all group border border-transparent hover:border-primary/10 bg-navy/20">
                                    <div class="flex items-center gap-3">
                                        <div class="w-3 h-3 rounded-md shadow-sm"
                                            :style="{ backgroundColor: getBundleColor(index) }"></div>
                                        <div>
                                            <h4 class="text-sm font-bold text-mainText group-hover:text-primary transition-colors line-clamp-1"
                                                x-text="bundle.title"></h4>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <span class="text-[10px] font-bold text-mutedText uppercase tracking-wider"
                                                    x-text="bundle.sales_count + ' Sales'"></span>
                                                <span class="w-1 h-1 rounded-full bg-mutedText/30"></span>
                                                <span class="text-[10px] font-bold text-primary"
                                                    x-text="formatCurrency(bundle.revenue)"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-black text-mainText"
                                            x-text="calculatePercentage(bundle.sales_count) + '%'"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column (Transactions & Registrations) --}}
            <div class="space-y-8">

                {{-- Recent Registrations --}}
                <div class="bg-surface p-6 rounded-2xl shadow-sm border border-primary/10">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-mainText">New Students</h3>
                        <a href="{{ route('admin.users.index') }}"
                            class="text-xs font-bold text-primary hover:text-secondary">View All</a>
                    </div>
                    <div class="space-y-4">
                        <template x-for="user in stats.recent_registrations" :key="user.id">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-navy flex items-center justify-center text-sm font-bold text-primary border border-primary/10 overflow-hidden">
                                    <template x-if="user.profile_picture">
                                        <img :src="'/storage/' + user.profile_picture" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!user.profile_picture">
                                        <span x-text="user.name.charAt(0)"></span>
                                    </template>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-mainText" x-text="user.name"></p>
                                    <p class="text-xs text-mutedText"
                                        x-text="new Date(user.created_at).toLocaleDateString()"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                @can('manage-transactions')
                    {{-- Recent Transactions --}}
                    <div class="bg-surface p-6 rounded-2xl shadow-sm border border-primary/10">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-mainText">Recent Transactions</h3>
                            <a href="{{ route('admin.orders.index') }}"
                                class="text-xs font-bold text-primary hover:text-secondary">View All</a>
                        </div>
                        <div class="space-y-4">
                            <template x-for="txn in stats.recent_transactions" :key="txn.id">
                                <div
                                    class="flex items-center justify-between p-3 rounded-xl bg-navy/50 border border-primary/5">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-surface flex items-center justify-center text-xs font-bold text-mainText shadow-sm">
                                            <span x-text="txn.user ? txn.user.name.charAt(0) : '?'"></span>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-mainText"
                                                x-text="txn.user ? txn.user.name : 'Unknown'"></p>
                                            <p class="text-[10px] uppercase font-bold tracking-wider"
                                                :class="txn.status === 'success' ? 'text-green-600' : 'text-orange-600'"
                                                x-text="txn.status"></p>
                                        </div>
                                    </div>
                                    <span class="text-sm font-bold text-mainText" x-text="formatCurrency(txn.amount)"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                @endcan

            </div>
        </div>

        {{-- Payout Details Modal --}}
        <div x-show="showPayoutModal" 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             style="display: none;">
            
            <div class="bg-surface rounded-2xl w-full max-w-4xl shadow-xl border border-primary/10 overflow-hidden flex flex-col max-h-[85vh]"
                 @click.away="showPayoutModal = false">
                
                {{-- Modal Header --}}
                <div class="p-6 border-b border-primary/5 flex justify-between items-center bg-navy/20">
                    <div>
                        <h3 class="text-lg font-bold text-mainText" x-text="modalTitle"></h3>
                        <p class="text-xs text-mutedText mt-1">Detailed list of commissions for this category.</p>
                    </div>
                    <button @click="showPayoutModal = false" class="text-mutedText hover:text-mainText p-2 rounded-lg hover:bg-primary/5 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="p-6 overflow-y-auto flex-1">
                    
                    {{-- 1. Hold Table --}}
                    <div x-show="modalType === 'hold'">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-primary/5 text-xs font-bold text-mutedText uppercase tracking-wider">
                                        <th class="pb-3 font-semibold">User</th>
                                        <th class="pb-3 font-semibold">Amount</th>
                                        <th class="pb-3 font-semibold">Created Date</th>
                                        <th class="pb-3 font-semibold">Release Date</th>
                                        <th class="pb-3 font-semibold">Remaining Hold Time</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-primary/5 text-sm">
                                    <template x-for="item in stats.hold_commissions_details" :key="item.id">
                                        <tr class="hover:bg-primary/5 transition-colors">
                                            <td class="py-3.5">
                                                <div class="font-bold text-mainText" x-text="item.user_name"></div>
                                                <div class="text-xs text-mutedText" x-text="item.user_email"></div>
                                            </td>
                                            <td class="py-3.5 font-bold text-mainText" x-text="formatCurrency(item.amount)"></td>
                                            <td class="py-3.5 text-mutedText" x-text="new Date(item.created_at).toLocaleString()"></td>
                                            <td class="py-3.5 text-mutedText" x-text="new Date(item.available_at).toLocaleString()"></td>
                                            <td class="py-3.5">
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                                                    :class="item.remaining_seconds > 0 ? 'bg-orange-50 text-orange-600 border border-orange-100' : 'bg-green-50 text-green-600 border border-green-100'"
                                                    x-text="formatRemainingTime(item.remaining_seconds)">
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="!stats.hold_commissions_details || stats.hold_commissions_details.length === 0">
                                        <tr>
                                            <td colspan="5" class="py-8 text-center text-mutedText font-medium">
                                                No hold earnings found.
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- 2. Available Table --}}
                    <div x-show="modalType === 'available'">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-primary/5 text-xs font-bold text-mutedText uppercase tracking-wider">
                                        <th class="pb-3 font-semibold">User</th>
                                        <th class="pb-3 font-semibold">Amount</th>
                                        <th class="pb-3 font-semibold">Created Date</th>
                                        <th class="pb-3 font-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-primary/5 text-sm">
                                    <template x-for="item in stats.available_commissions_details" :key="item.id">
                                        <tr class="hover:bg-primary/5 transition-colors">
                                            <td class="py-3.5">
                                                <div class="font-bold text-mainText" x-text="item.user_name"></div>
                                                <div class="text-xs text-mutedText" x-text="item.user_email"></div>
                                            </td>
                                            <td class="py-3.5 font-bold text-mainText" x-text="formatCurrency(item.amount)"></td>
                                            <td class="py-3.5 text-mutedText" x-text="new Date(item.created_at).toLocaleString()"></td>
                                            <td class="py-3.5">
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-600 border border-green-100">
                                                    Available for Payout
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="!stats.available_commissions_details || stats.available_commissions_details.length === 0">
                                        <tr>
                                            <td colspan="4" class="py-8 text-center text-mutedText font-medium">
                                                No available earnings found.
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- 3. Paid Table --}}
                    <div x-show="modalType === 'paid'">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-primary/5 text-xs font-bold text-mutedText uppercase tracking-wider">
                                        <th class="pb-3 font-semibold">User</th>
                                        <th class="pb-3 font-semibold">Amount</th>
                                        <th class="pb-3 font-semibold">Paid Date</th>
                                        <th class="pb-3 font-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-primary/5 text-sm">
                                    <template x-for="item in stats.paid_commissions_details" :key="item.id">
                                        <tr class="hover:bg-primary/5 transition-colors">
                                            <td class="py-3.5">
                                                <div class="font-bold text-mainText" x-text="item.user_name"></div>
                                                <div class="text-xs text-mutedText" x-text="item.user_email"></div>
                                            </td>
                                            <td class="py-3.5 font-bold text-mainText" x-text="formatCurrency(item.amount)"></td>
                                            <td class="py-3.5 text-mutedText" x-text="item.processed_at ? new Date(item.processed_at).toLocaleString() : 'N/A'"></td>
                                            <td class="py-3.5">
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                                    Paid Successfully
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="!stats.paid_commissions_details || stats.paid_commissions_details.length === 0">
                                        <tr>
                                            <td colspan="4" class="py-8 text-center text-mutedText font-medium">
                                                No paid earnings found.
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                {{-- Modal Footer --}}
                <div class="p-6 border-t border-primary/5 flex justify-end bg-navy/20">
                    <button @click="showPayoutModal = false" class="px-4 py-2 bg-primary text-white font-bold rounded-xl hover:bg-secondary transition-all text-sm shadow-lg shadow-primary/20">
                        Close
                    </button>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('dashboard', () => ({
                    loading: false,
                    period: 'month',
                    selectedMonth: null,
                    selectedDate: '{{ now()->subDay()->toDateString() }}',
                    customDateStats: null,
                    availableMonths: [],
                    lastUpdated: new Date().toLocaleTimeString(),
                    showPayoutModal: false,
                    modalTitle: '',
                    modalType: '',
                    stats: {
                        total_revenue: 0,
                        revenue_growth: 0,
                        total_users: 0,
                        new_users_today: 0,
                        total_courses: 0,
                        active_courses: 0,
                        pending_commission: 0,
                        total_hold_commission: 0,
                        total_available_commission: 0,
                        hold_commissions_details: [],
                        available_commissions_details: [],
                        paid_commissions_details: [],
                        today_revenue: 0,
                        yesterday_revenue: 0,
                        seven_days_revenue: 0,
                        thirty_days_revenue: 0,
                        all_time_revenue: 0,
                        today_profit: 0,
                        yesterday_profit: 0,
                        seven_days_profit: 0,
                        thirty_days_profit: 0,
                        all_time_profit: 0,
                        top_courses: [],
                        bundle_stats: [],
                        recent_registrations: [],
                        recent_transactions: [],
                        chart: {}
                    },

                    init() {
                        this.$nextTick(() => {
                            this.fetchStats();
                            this.fetchCustomDateStats();
                        });
                        setInterval(() => {
                            this.fetchStats();
                        }, 300000);
                    },

                    async fetchCustomDateStats() {
                        if (!this.selectedDate) {
                            this.customDateStats = null;
                            return;
                        }
                        try {
                            const url = `{{ route('admin.dashboard.stats') }}?date=${encodeURIComponent(this.selectedDate)}`;
                            const response = await fetch(url);
                            if (!response.ok) throw new Error('Network error');
                            const data = await response.json();
                            this.customDateStats = data.custom_date || null;
                        } catch (error) {
                            console.error('Custom date fetch failed:', error);
                        }
                    },

                    async fetchStats(month = null) {
                        if (this.loading) return;
                        this.loading = true;
                        try {
                            let url = `{{ route('admin.dashboard.stats') }}?period=${this.period}&refresh=1`;
                            if (month) {
                                url += `&month=${month}`;
                            }
                            const response = await fetch(url);
                            if (!response.ok) throw new Error('Network error');
                            const data = await response.json();
                            this.stats = {
                                ...this.stats,
                                ...data.aggregate
                            };
                            this.lastUpdated = new Date().toLocaleTimeString();
                            if (data.chart && data.chart.months) {
                                this.availableMonths = data.chart.months;
                            }
                            this.renderChart(data.chart || {});
                            this.renderBundleChart();
                        } catch (error) {
                            console.error('Dashboard fetch error:', error);
                        } finally {
                            this.loading = false;
                        }
                    },

                    selectAdminMonth(monthKey) {
                        this.selectedMonth = monthKey;
                        this.fetchStats(monthKey);
                    },

                    openPayoutModal(type) {
                        this.modalType = type;
                        this.showPayoutModal = true;
                        if (type === 'hold') {
                            this.modalTitle = 'Hold Earnings Details';
                        } else if (type === 'available') {
                            this.modalTitle = 'Available Payout Details';
                        } else if (type === 'paid') {
                            this.modalTitle = 'Paid Payout Details';
                        }
                    },

                    formatCurrency(value) {
                        return new Intl.NumberFormat('en-IN', {
                            style: 'currency',
                            currency: 'INR',
                            maximumFractionDigits: 0
                        }).format(value || 0);
                    },

                    formatRemainingTime(seconds) {
                        if (seconds <= 0) return 'Available Soon';
                        const days = Math.floor(seconds / (3600*24));
                        const hours = Math.floor((seconds % (3600*24)) / 3600);
                        const minutes = Math.floor((seconds % 3600) / 60);
                        
                        let parts = [];
                        if (days > 0) parts.push(`${days}d`);
                        if (hours > 0) parts.push(`${hours}h`);
                        if (minutes > 0 || parts.length === 0) parts.push(`${minutes}m`);
                        return parts.join(' ');
                    },

                    renderChart(chartData) {
                        const canvas = document.getElementById('salesChart');
                        if (!canvas) return; // Chart section hidden for users without permission
                        const ctx = canvas.getContext('2d');
                        if (window.salesChartInstance) window.salesChartInstance.destroy();

                        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                        gradient.addColorStop(0, 'rgba(247, 148, 29, 0.2)');
                        gradient.addColorStop(1, 'rgba(247, 148, 29, 0.0)');

                        window.salesChartInstance = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: chartData.labels || [],
                                datasets: [{
                                    label: chartData.month_label ? (chartData.month_label + ' Revenue') : 'Revenue',
                                    data: chartData.data || [],
                                    borderColor: '#F7941D',
                                    backgroundColor: gradient,
                                    borderWidth: 2,
                                    pointBackgroundColor: '#FFFFFF',
                                    pointBorderColor: '#F7941D',
                                    pointBorderWidth: 2,
                                    pointRadius: 4,
                                    pointHoverRadius: 6,
                                    fill: true,
                                    tension: 0.4
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                onClick: (event, elements) => {
                                    if (this.period === '6months' && !this.selectedMonth && elements.length > 0) {
                                        const index = elements[0].index;
                                        if (this.availableMonths && this.availableMonths[index]) {
                                            this.selectAdminMonth(this.availableMonths[index].key);
                                        }
                                    }
                                },
                                interaction: {
                                    mode: 'index',
                                    intersect: false
                                },
                                plugins: {
                                    legend: {
                                        display: false
                                    },
                                    tooltip: {
                                        backgroundColor: '#FFFFFF',
                                        titleColor: '#2D2D2D',
                                        bodyColor: '#555555',
                                        borderColor: 'rgba(0,0,0,0.05)',
                                        borderWidth: 1,
                                        padding: 10,
                                        displayColors: false,
                                        titleFont: {
                                            family: "'Outfit', sans-serif",
                                            size: 13
                                        },
                                        bodyFont: {
                                            family: "'Outfit', sans-serif",
                                            size: 12
                                        },
                                        callbacks: {
                                            label: (c) => new Intl.NumberFormat('en-IN', {
                                                style: 'currency',
                                                currency: 'INR'
                                            }).format(c.parsed.y)
                                        }
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grid: {
                                            color: 'rgba(0,0,0,0.03)',
                                            drawBorder: false
                                        },
                                        ticks: {
                                            color: '#888888',
                                            font: {
                                                family: "'Outfit', sans-serif",
                                                size: 11
                                            },
                                            callback: (v) => '₹' + v.toLocaleString('en-IN')
                                        }
                                    },
                                    x: {
                                        grid: {
                                            display: false
                                        },
                                        ticks: {
                                            color: '#888888',
                                            font: {
                                                family: "'Outfit', sans-serif",
                                                size: 11
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    },

                    getBundleColor(index) {
                        const colors = [
                            '#F7941D', // Primary Orange
                            '#242331', // Navy
                            '#10B981', // Emerald
                            '#3B82F6', // Blue
                            '#8B5CF6', // Violet
                            '#EC4899', // Pink
                            '#F59E0B', // Amber
                            '#06B6D4' // Cyan
                        ];
                        return colors[index % colors.length];
                    },

                    calculatePercentage(count) {
                        const total = this.stats.bundle_stats.reduce((acc, b) => acc + b.sales_count, 0);
                        if (total === 0) return 0;
                        return Math.round((count / total) * 100);
                    },

                    renderBundleChart() {
                        const canvas = document.getElementById('bundleChart');
                        if (!canvas || !this.stats.bundle_stats || this.stats.bundle_stats.length === 0)
                            return;
                        const ctx = canvas.getContext('2d');
                        if (window.bundleChartInstance) window.bundleChartInstance.destroy();

                        const labels = this.stats.bundle_stats.map(b => b.title);
                        const data = this.stats.bundle_stats.map(b => b.sales_count);
                        const backgroundColors = this.stats.bundle_stats.map((_, i) => this.getBundleColor(
                            i));

                        window.bundleChartInstance = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: labels,
                                datasets: [{
                                    data: data,
                                    backgroundColor: backgroundColors,
                                    borderWidth: 2,
                                    borderColor: '#FFFFFF',
                                    hoverOffset: 15,
                                    cutout: '75%'
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    },
                                    tooltip: {
                                        backgroundColor: '#FFFFFF',
                                        titleColor: '#2D2D2D',
                                        bodyColor: '#555555',
                                        borderColor: 'rgba(0,0,0,0.05)',
                                        borderWidth: 1,
                                        padding: 12,
                                        displayColors: true,
                                        boxWidth: 8,
                                        boxHeight: 8,
                                        boxPadding: 6,
                                        usePointStyle: true,
                                        callbacks: {
                                            label: (c) => ` ${c.label}: ${c.raw} Units`
                                        }
                                    }
                                },
                                animation: {
                                    animateScale: true,
                                    animateRotate: true
                                }
                            }
                        });
                    }
                }));
            });
        </script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const pickerEl = document.getElementById('dashboard-date-picker');
                if (pickerEl && typeof flatpickr !== 'undefined') {
                    window.dashboardDatePicker = flatpickr(pickerEl, {
                        dateFormat: 'Y-m-d',
                        altInput: true,
                        altFormat: 'd M Y',
                        maxDate: 'today',
                        disableMobile: true,
                        onChange: function(selectedDates, dateStr) {
                            const root = pickerEl.closest('[x-data]');
                            if (root && root._x_dataStack && root._x_dataStack[0]) {
                                root._x_dataStack[0].selectedDate = dateStr;
                                root._x_dataStack[0].fetchCustomDateStats();
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
