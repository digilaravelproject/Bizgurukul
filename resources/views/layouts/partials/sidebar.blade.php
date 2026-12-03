<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-navy border-r border-primary/10 transform transition-transform duration-300 ease-in-out md:fixed md:translate-x-0 flex flex-col h-screen overflow-hidden shadow-xl md:shadow-none">

    <div class="relative z-10 flex flex-col h-full bg-customWhite overflow-hidden">

        {{-- 1. Logo Section (Fixed at Top) --}}
        <div class="p-6 flex justify-between items-center h-20 border-b border-navy flex-shrink-0">
            <div class="flex items-center space-x-3">
                <a href="{{ url('/') }}" class="w-auto h-9 flex items-center justify-center group/logo">
                    <img src="{{ Storage::url('site_images/logo1.png') }}" alt="Logo"
                        class="h-full w-auto object-contain group-hover/logo:scale-105 transition-transform" loading="lazy">
                </a>
            </div>

            {{-- Mobile Close Button --}}
            <button @click="sidebarOpen = false" class="md:hidden text-mutedText hover:text-primary transition p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        {{-- 2. Nav Menu (Scrollable Area) --}}
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto custom-scrollbar" x-data="{
            lmsOpen: {{ request()->routeIs('admin.courses.*', 'admin.categories.*', 'admin.lessons.*', 'admin.bundles.*', 'admin.beginner-guide', 'admin.resources', 'admin.certificate.*') ? 'true' : 'false' }},
            promoOpen: {{ request()->routeIs('admin.coupons.*', 'admin.coupon-packages.*') ? 'true' : 'false' }},
            resourceHubOpen: {{ request()->routeIs('admin.resource-categories.*', 'admin.general-resources.*') ? 'true' : 'false' }},
            userOpen: {{ request()->routeIs('admin.users.*', 'admin.leads.*', 'admin.kyc.*', 'admin.verifications.*', 'admin.communities.*', 'admin.contact-inquiries.*') ? 'true' : 'false' }},
            affiliateOpen: {{ request()->routeIs('admin.affiliate.*', 'admin.payouts.*', 'admin.achievements.*', 'admin.rewards.dashboard') ? 'true' : 'false' }},
            careerOpen: {{ request()->routeIs('admin.career-jobs.*', 'admin.career-titles.*', 'admin.career-locations.*', 'admin.career-experiences.*', 'admin.career-salaries.*', 'admin.career-skills.*') ? 'true' : 'false' }},
            settingsOpen: {{ request()->routeIs('admin.settings.*', 'admin.taxes.*', 'admin.email-templates.*', 'admin.roles.*', 'admin.activity-logs.*', 'admin.surveys.*') ? 'true' : 'false' }}
        }">

            {{-- OPERATIONS — Dashboard is visible to everyone in admin panel --}}
            <div class="mb-4 space-y-1">
                <p class="text-[10px] font-bold text-mutedText/50 uppercase tracking-[0.2em] px-4 mb-2">Operations</p>
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-4 py-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.dashboard') ? 'bg-primary/10 text-primary shadow-sm' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    <span class="font-bold text-sm">Dashboard Overview</span>
                </a>

                @can('manage-transactions')
                <a href="{{ route('admin.orders.index') }}"
                    class="flex items-center px-4 py-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.orders.*') ? 'bg-primary/10 text-primary shadow-sm' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="font-bold text-sm">Order History</span>
                </a>
                @endcan


                <a href="{{ route('admin.profile.edit') }}"
                    class="flex items-center px-4 py-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.profile.*') ? 'bg-primary/10 text-primary shadow-sm' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="font-bold text-sm">My Profile</span>
                </a>
            </div>

            {{-- COURSE & CONTENT — academic permissions --}}
            @canany(['manage-courses', 'manage-categories', 'manage-bundles', 'manage-certificates'])
            <div class="pt-2">
                <p class="text-[10px] font-bold text-mutedText/50 uppercase tracking-[0.2em] px-4 mb-2">Content Engine</p>
                <button @click="lmsOpen = !lmsOpen"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('admin.courses.*', 'admin.categories.*', 'admin.bundles.*', 'admin.beginner-guide*', 'admin.resources*', 'admin.certificate.*') ? 'bg-navy text-primary' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <span class="font-bold text-sm">Academic Manager</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-300" :class="lmsOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="lmsOpen" x-cloak x-transition class="ml-4 pl-4 mt-2 space-y-1 border-l-2 border-primary/20">
                    @can('manage-courses')
                    <a href="{{ route('admin.courses.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.courses.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        All Courses
                    </a>
                    @endcan
                    @canany(['manage-categories', 'manage-courses'])
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.categories.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        Categories
                    </a>
                    @endcanany
                    @canany(['manage-bundles', 'manage-courses'])
                    <a href="{{ route('admin.bundles.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.bundles.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        Bundles (Combos)
                    </a>
                    @endcanany
                    @can('manage-courses')
                    <a href="{{ route('admin.beginner-guide') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.beginner-guide*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Beginner's Guide
                    </a>
                    <a href="{{ route('admin.resources') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.resources*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        Resources
                    </a>
                    @endcan
                    @canany(['manage-certificates', 'manage-courses'])
                    <a href="{{ route('admin.certificate.settings') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.certificate.settings') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Certificate Template
                    </a>
                    @endcanany
                </div>
            </div>
            @endcanany

            {{-- PROMO SYSTEM — manage-coupons or manage-courses permission --}}
            @canany(['manage-coupons', 'manage-courses'])
            <div class="pt-2">
                <p class="text-[10px] font-bold text-mutedText/50 uppercase tracking-[0.2em] px-4 mb-2">Growth Lab</p>
                <button @click="promoOpen = !promoOpen"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('admin.coupons.*', 'admin.coupon-packages.*') ? 'bg-navy text-primary' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                        </svg>
                        <span class="font-bold text-sm">Coupon Engine</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-300" :class="promoOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="promoOpen" x-cloak x-transition class="ml-4 pl-4 mt-2 space-y-1 border-l-2 border-primary/20">
                    <a href="{{ route('admin.coupon-packages.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.coupon-packages.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                        Coupon Packages
                    </a>
                    <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.coupons.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                        Active Coupons
                    </a>
                </div>
            </div>
            @endcanany
            {{-- RESOURCES HUB — manage-courses permission --}}
            @can('manage-courses')
            <div class="pt-2">
                <p class="text-[10px] font-bold text-mutedText/50 uppercase tracking-[0.2em] px-4 mb-2">Resources Hub</p>
                <button @click="resourceHubOpen = !resourceHubOpen"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('admin.resource-categories.*', 'admin.general-resources.*') ? 'bg-navy text-primary' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <span class="font-bold text-sm">Resource Manager</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-300" :class="resourceHubOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="resourceHubOpen" x-cloak x-transition class="ml-4 pl-4 mt-2 space-y-1 border-l-2 border-primary/20">
                    <a href="{{ route('admin.resource-categories.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.resource-categories.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        Categories
                    </a>
                    <a href="{{ route('admin.general-resources.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.general-resources.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                        All Resources
                    </a>
                </div>
            </div>
            @endcan

            {{-- USER HUB — manage-users or manage-kyc or manage-transactions permission --}}
            @canany(['manage-users', 'manage-kyc', 'manage-transactions'])
            <div class="pt-2">
                <p class="text-[10px] font-bold text-mutedText/50 uppercase tracking-[0.2em] px-4 mb-2">User Hub</p>
                <button @click="userOpen = !userOpen"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('admin.users.*', 'admin.leads.*', 'admin.kyc.*', 'admin.verifications.*', 'admin.communities.*', 'admin.contact-inquiries.*') ? 'bg-navy text-primary' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="font-bold text-sm">Student Control</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-300" :class="userOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="userOpen" x-cloak x-transition class="ml-4 pl-4 mt-2 space-y-1 border-l-2 border-primary/20">
                    @can('manage-users')
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.users.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Full Directory
                    </a>
                    <a href="{{ route('admin.leads.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.leads.index') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-hourglass-half text-[12px]"></i>
                        Pending Leads
                    </a>
                    @endcan
                    @canany(['manage-kyc', 'manage-transactions'])
                    <a href="{{ route('admin.verifications.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.verifications.*', 'admin.kyc.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-user-check text-[12px]"></i>
                        Verifications Hub
                    </a>
                    @endcanany
                    @can('manage-users')
                    <a href="{{ route('admin.communities.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.communities.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-users text-[12px]"></i>
                        Community Hub
                    </a>
                    <a href="{{ route('admin.contact-inquiries.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.contact-inquiries.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-envelope-open-text text-[12px]"></i>
                        Contact Inquiries
                    </a>
                    @endcan
                </div>
            </div>
            @endcanany

            {{-- REVENUE HUB — manage-affiliate, manage-payouts, or manage-transactions permission --}}
            @canany(['manage-affiliate', 'manage-payouts', 'manage-transactions'])
            <div class="pt-2">
                <p class="text-[10px] font-bold text-mutedText/50 uppercase tracking-[0.2em] px-4 mb-2">Revenue Hub</p>
                <button @click="affiliateOpen = !affiliateOpen"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('admin.affiliate.*', 'admin.payouts.*', 'admin.achievements.*', 'admin.rewards.*') ? 'bg-navy text-primary' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="font-bold text-sm">Affiliate Program</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-300" :class="affiliateOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="affiliateOpen" x-cloak x-transition class="ml-4 pl-4 mt-2 space-y-1 border-l-2 border-primary/20">
                    @canany(['manage-affiliate', 'manage-transactions'])
                    <a href="{{ route('admin.affiliate.rules.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.affiliate.rules.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Commission Rules
                    </a>
                    @endcanany
                    @canany(['manage-payouts', 'manage-affiliate', 'manage-transactions'])
                    <a href="{{ route('admin.payouts.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.payouts.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-hand-holding-usd text-[14px]"></i>
                        Withdrawal Requests
                    </a>
                    @endcanany
                    @canany(['manage-affiliate', 'manage-transactions'])
                    <a href="{{ route('admin.rewards.dashboard') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.rewards.dashboard') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-medal text-[14px]"></i>
                        Reward Mastery
                    </a>
                    <a href="{{ route('admin.affiliate.history') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.affiliate.history') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Commission History
                    </a>
                    <a href="{{ route('admin.achievements.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.achievements.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-gift text-[14px]"></i>
                        Reward Milestones
                    </a>
                    <a href="{{ route('admin.offers.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.offers.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-tags text-[14px]"></i>
                        Offer Manager
                    </a>
                    <a href="{{ route('admin.affiliate.settings') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.affiliate.settings') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        Global Settings
                    </a>
                    @endcanany
                </div>
            </div>
            @endcanany

            {{-- CAREER HUB — manage-courses permission --}}
            @can('manage-courses')
            <div class="pt-2">
                <p class="text-[10px] font-bold text-mutedText/50 uppercase tracking-[0.2em] px-4 mb-2">Career Hub</p>
                <button @click="careerOpen = !careerOpen"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('admin.career-jobs.*', 'admin.career-titles.*', 'admin.career-locations.*', 'admin.career-experiences.*', 'admin.career-salaries.*', 'admin.career-skills.*') ? 'bg-navy text-primary' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span class="font-bold text-sm">Job Portal</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-300" :class="careerOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="careerOpen" x-cloak x-transition class="ml-4 pl-4 mt-2 space-y-1 border-l-2 border-primary/20">
                    <a href="{{ route('admin.career-jobs.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.career-jobs.index', 'admin.career-jobs.edit', 'admin.career-jobs.show') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-briefcase text-[12px]"></i>
                        Manage Jobs
                    </a>
                    <a href="{{ route('admin.career-jobs.create') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.career-jobs.create') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-plus-circle text-[12px]"></i>
                        Post New Job
                    </a>
                    <div class="pt-2 pb-1">
                        <p class="text-[9px] font-bold text-mutedText/40 uppercase tracking-widest px-4">Master Data</p>
                    </div>
                    <a href="{{ route('admin.career-titles.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.career-titles.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-heading text-[12px]"></i>
                        Job Titles
                    </a>
                    <a href="{{ route('admin.career-locations.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.career-locations.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-map-marker-alt text-[12px]"></i>
                        Locations
                    </a>
                    <a href="{{ route('admin.career-experiences.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.career-experiences.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-history text-[12px]"></i>
                        Experience Levels
                    </a>
                    <a href="{{ route('admin.career-salaries.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.career-salaries.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-money-bill-wave text-[12px]"></i>
                        Salary Ranges
                    </a>
                    <a href="{{ route('admin.career-skills.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.career-skills.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-tools text-[12px]"></i>
                        Skills
                    </a>
                </div>
            </div>
            @endcan

            {{-- PLATFORM SETTINGS — manage-settings or view-activity-logs permission --}}
            @canany(['manage-settings', 'view-activity-logs'])
            <div class="pt-2">
                <p class="text-[10px] font-bold text-mutedText/50 uppercase tracking-[0.2em] px-4 mb-2">Config</p>
                <button @click="settingsOpen = !settingsOpen"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('admin.settings.*', 'admin.taxes.*', 'admin.email-templates.*', 'admin.roles.*', 'admin.activity-logs.*', 'admin.surveys.*') ? 'bg-navy text-primary' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <span class="font-bold text-sm">Platform Settings</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-300" :class="settingsOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="settingsOpen" x-cloak x-transition class="ml-4 pl-4 mt-2 space-y-1 border-l-2 border-primary/20">
                    @can('manage-settings')
                    <a href="{{ route('admin.settings.billing') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.settings.billing') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        Billing / Company
                    </a>
                    <a href="{{ route('admin.settings.wallet') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.settings.wallet') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-wallet text-[11px]"></i>
                        Wallet Settings
                    </a>
                    <a href="{{ route('admin.settings.payment') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.settings.payment') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-credit-card text-[11px]"></i>
                        Payment Gateway
                    </a>
                    <a href="{{ route('admin.settings.email') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.settings.email*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-envelope text-[11px]"></i>
                        Email Configuration
                    </a>
                    <a href="{{ route('admin.email-templates.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.email-templates.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-mail-bulk text-[11px]"></i>
                        Email Templates
                    </a>
                    <a href="{{ route('admin.settings.2fa') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.settings.2fa') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-shield-alt text-[11px]"></i>
                        Two-Factor Security
                    </a>
                    <a href="{{ route('admin.taxes.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.taxes.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Tax Management
                    </a>
                    <a href="{{ route('admin.surveys.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.surveys.index') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-poll-h text-[11px]"></i>
                        Survey Management
                    </a>
                    <a href="{{ route('admin.surveys.responses') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.surveys.responses') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-clipboard-list text-[11px]"></i>
                        Survey Responses
                    </a>
                    @endcan
                    @canany(['view-activity-logs', 'manage-settings'])
                    <a href="{{ route('admin.activity-logs.index') }}" class="flex items-center gap-3 py-2 px-4 text-xs rounded-lg transition-all {{ request()->routeIs('admin.activity-logs.*') ? 'text-primary font-bold bg-primary/5' : 'text-mutedText hover:text-primary' }}">
                        <i class="fas fa-history text-[11px]"></i>
                        Activity Logs
                    </a>
                    @endcanany
                </div>
            </div>
            @endcanany

            {{-- ROLES & PERMISSIONS — manage-roles (shown separately or inside settings) --}}
            @can('manage-roles')
            <div class="pt-2">
                <p class="text-[10px] font-bold text-mutedText/50 uppercase tracking-[0.2em] px-4 mb-2">Security</p>
                <a href="{{ route('admin.roles.index') }}"
                    class="flex items-center px-4 py-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.roles.*') ? 'bg-primary/10 text-primary shadow-sm' : 'text-mutedText hover:bg-navy hover:text-primary' }}">
                    <i class="fas fa-user-shield w-5 h-5 mr-3 text-[16px]"></i>
                    <span class="font-bold text-sm">Roles & Permissions</span>
                </a>
            </div>
            @endcan

        </nav>

        {{-- 3. Footer Section (Pinned to Bottom) --}}
        <div class="p-4 mt-auto border-t border-navy bg-customWhite flex-shrink-0">
            <div class="flex items-center p-2 rounded-xl border border-primary/5 bg-customWhite">
                <div class="h-9 w-9 rounded-lg brand-gradient flex items-center justify-center text-white font-bold text-xs shadow-md">
                    {{ substr(Auth::user()->name ?? 'AD', 0, 2) }}
                </div>
                <div class="ml-3 flex-1 overflow-hidden">
                    <p class="text-xs font-bold text-mainText truncate">{{ Auth::user()->name ?? 'Administrator' }}</p>
                    <p class="text-[9px] text-primary font-bold uppercase tracking-wider">{{ Auth::user()->roles->first()->name ?? 'Staff' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="ml-1">
                    @csrf
                    <button type="submit" class="p-1.5 text-mutedText hover:text-secondary transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

{{-- Add this CSS in your style tag to hide Alpine flicker and make scrollbar look nice --}}
<style>
    [x-cloak] { display: none !important; }

    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.2);
    }
</style>
