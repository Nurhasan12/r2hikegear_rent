<!-- Top Bar -->
<header
    class="h-20 bg-surface-container-lowest border-b border-outline-variant px-margin-desktop flex items-center justify-between sticky top-0 z-40">
    <div class="flex items-center gap-2 text-sm">
        <span class="text-on-surface-variant">Admin</span>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="font-semibold text-primary">Dashboard Overview</span>
    </div>
    <div class="flex items-center gap-6">
        <div class="relative group">
            <span
                class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-outline group-focus-within:text-primary transition-colors">search</span>
            <input
                class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded text-sm w-80 focus:ring-1 focus:ring-primary/20 transition-all placeholder:text-outline"
                placeholder="Search gear, orders..." type="text" />
        </div>
        <button
            class="relative p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors">
            <span class="material-symbols-outlined">notifications</span>
            <span
                class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-surface-container-lowest"></span>
        </button>
        <button
            class="bg-primary text-white text-sm font-semibold px-5 py-2.5 rounded flex items-center gap-2 hover:opacity-90 transition-all shadow-sm">
            <span class="material-symbols-outlined text-lg">add</span>
            Add New Gear
        </button>
    </div>
</header>
<div class="p-margin-desktop space-y-gutter max-w-container-max mx-auto w-full">
    <!-- Summary Analytics -->
    <section class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
        <div
            class="bg-surface-container-low p-6 rounded border border-outline-variant/30 hover:shadow-sm transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-primary/5 rounded text-primary">
                    <span class="material-symbols-outlined">payments</span>
                </div>
                <div class="flex items-center text-success text-[10px] font-bold bg-success/5 px-2 py-1 rounded">
                    <span class="material-symbols-outlined text-[12px] mr-1">trending_up</span>
                    +12.5%
                </div>
            </div>
            <p class="text-on-surface-variant text-[10px] font-semibold uppercase tracking-wider">Total
                Revenue (MTD)</p>
            <h3 class="text-2xl font-bold mt-1 text-primary">Rp 42.5M</h3>
            <div class="mt-4 h-0.5 w-full bg-outline-variant/20 rounded-full">
                <div class="h-full bg-primary w-3/4 rounded-full"></div>
            </div>
        </div>
        <div
            class="bg-surface-container-low p-6 rounded border border-outline-variant/30 hover:shadow-sm transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-secondary/5 rounded text-secondary">
                    <span class="material-symbols-outlined">shopping_cart</span>
                </div>
                <div class="px-2 py-1 bg-surface-variant rounded text-[10px] font-bold text-on-surface-variant">
                    STEADY</div>
            </div>
            <p class="text-on-surface-variant text-[10px] font-semibold uppercase tracking-wider">Active
                Rentals</p>
            <h3 class="text-2xl font-bold mt-1 text-primary">128 <span
                    class="text-sm font-normal text-on-surface-variant">Units</span></h3>
            <p class="text-[11px] text-on-surface-variant mt-3">85% inventory utilization</p>
        </div>
        <div
            class="bg-surface-container-low p-6 rounded border border-outline-variant/30 hover:shadow-sm transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-info/5 rounded text-info">
                    <span class="material-symbols-outlined">pending_actions</span>
                </div>
                <span class="flex h-2 w-2 rounded-full bg-error"></span>
            </div>
            <p class="text-on-surface-variant text-[10px] font-semibold uppercase tracking-wider">New
                Requests</p>
            <h3 class="text-2xl font-bold mt-1 text-primary">15 <span
                    class="text-xs font-bold text-error ml-1">URGENT</span></h3>
            <p class="text-[11px] text-on-surface-variant mt-3">Avg response: 12 mins</p>
        </div>
        <div
            class="bg-surface-container-low p-6 rounded border border-outline-variant/30 hover:shadow-sm transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-warning/5 rounded text-warning">
                    <span class="material-symbols-outlined">build</span>
                </div>
                <div class="px-2 py-1 bg-warning/5 rounded text-[10px] font-bold text-warning">ACTION</div>
            </div>
            <p class="text-on-surface-variant text-[10px] font-semibold uppercase tracking-wider">
                Maintenance Alerts</p>
            <h3 class="text-2xl font-bold mt-1 text-primary">4 <span
                    class="text-sm font-normal text-on-surface-variant">Items</span></h3>
            <p class="text-[11px] text-on-surface-variant mt-3">2 Carriers, 2 Tents due today</p>
        </div>
    </section>
    <!-- Operational Summary & Inventory Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        <!-- Operational Summary Replace Chart -->
        <div class="lg:col-span-2 bg-surface-container-low rounded border border-outline-variant/30 p-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h3 class="font-bold text-lg text-primary">Operational Summary</h3>
                    <p class="text-sm text-on-surface-variant">Key performance metrics for this week</p>
                </div>
                <button class="text-xs font-semibold text-primary flex items-center gap-1 hover:underline">
                    View Detailed Reports <span class="material-symbols-outlined text-xs">arrow_forward</span>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-lg">verified_user</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Returns Audit</span>
                    </div>
                    <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/20">
                        <p class="text-2xl font-bold text-primary">98.2%</p>
                        <p class="text-[11px] text-on-surface-variant mt-1">Equipment health score after
                            return</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-lg">timer</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Prep
                            Efficiency</span>
                    </div>
                    <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/20">
                        <p class="text-2xl font-bold text-primary">42m</p>
                        <p class="text-[11px] text-on-surface-variant mt-1">Average turnaround per rental
                            kit</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-lg">person_add</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest">New Clients</span>
                    </div>
                    <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/20">
                        <p class="text-2xl font-bold text-primary">24</p>
                        <p class="text-[11px] text-on-surface-variant mt-1">Registered hikers in last 7
                            days</p>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-outline-variant/20">
                <div class="flex items-center justify-between text-xs font-medium mb-4">
                    <span class="text-on-surface-variant uppercase tracking-widest text-[10px]">Peak Demand
                        Hours</span>
                    <span class="text-primary">Thursday - Saturday</span>
                </div>
                <div class="flex gap-1 h-12">
                    <div class="flex-1 bg-surface-container-high rounded-sm opacity-30"></div>
                    <div class="flex-1 bg-surface-container-high rounded-sm opacity-40"></div>
                    <div class="flex-1 bg-primary/20 rounded-sm"></div>
                    <div class="flex-1 bg-primary/40 rounded-sm"></div>
                    <div class="flex-1 bg-primary/60 rounded-sm"></div>
                    <div class="flex-1 bg-primary/80 rounded-sm"></div>
                    <div class="flex-1 bg-primary rounded-sm"></div>
                </div>
                <div class="flex justify-between mt-2 text-[9px] text-outline uppercase tracking-tighter">
                    <span>Mon</span>
                    <span>Tue</span>
                    <span>Wed</span>
                    <span>Thu</span>
                    <span>Fri</span>
                    <span>Sat</span>
                    <span>Sun</span>
                </div>
            </div>
        </div>
        <!-- Inventory Snapshot -->
        <div class="bg-surface-container-low rounded border border-outline-variant/30 p-6 flex flex-col">
            <h3 class="font-bold text-lg mb-6 text-primary">Inventory Status</h3>
            <div class="space-y-6 flex-1">
                <div class="flex items-center gap-4">
                    <div class="progress-circle w-12 h-12 rounded-full flex items-center justify-center text-[10px] font-bold text-primary"
                        style="--percentage: 84">
                        84%
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-bold text-on-surface">Tents &amp; Shelters</span>
                            <span class="text-xs text-on-surface-variant font-medium">42/50</span>
                        </div>
                        <p class="text-[11px] text-on-surface-variant">High demand for 4-person tents</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="progress-circle w-12 h-12 rounded-full flex items-center justify-center text-[10px] font-bold text-primary"
                        style="--percentage: 18">
                        18%
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-bold text-on-surface">Carriers (Large)</span>
                            <span class="text-xs text-on-surface-variant font-medium">15/80</span>
                        </div>
                        <p class="text-[11px] text-error font-medium">Critical: Stock nearly empty</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="progress-circle w-12 h-12 rounded-full flex items-center justify-center text-[10px] font-bold text-primary"
                        style="--percentage: 93">
                        93%
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-bold text-on-surface">Cooking Kits</span>
                            <span class="text-xs text-on-surface-variant font-medium">112/120</span>
                        </div>
                        <p class="text-[11px] text-on-surface-variant">Optimal stock level</p>
                    </div>
                </div>
            </div>
            <button
                class="mt-6 w-full py-2.5 border border-outline-variant/40 rounded text-[10px] font-bold uppercase tracking-widest text-primary hover:bg-surface-container transition-colors">
                Restock Catalog
            </button>
        </div>
    </div>
    <!-- Recent Orders Table -->
    <section class="bg-surface-container-low rounded border border-outline-variant/30 overflow-hidden shadow-sm">
        <div class="px-8 py-6 border-b border-outline-variant/30 flex justify-between items-center">
            <h3 class="font-bold text-lg text-primary">Recent Orders</h3>
            <div class="flex items-center gap-3">
                <button class="p-2 hover:bg-surface-container-high rounded transition-colors text-outline">
                    <span class="material-symbols-outlined text-xl">filter_list</span>
                </button>
                <button class="text-xs font-bold text-primary hover:underline">View All Orders</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container/30">
                    <tr>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            Customer</th>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            Item</th>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            Duration</th>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            Status</th>
                        <th
                            class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant text-right">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    <tr class="hover:bg-surface-container/20 transition-colors group">
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded bg-primary-container/20 text-primary flex items-center justify-center font-bold text-xs">
                                    AS</div>
                                <div>
                                    <p class="text-sm font-semibold text-on-surface">Andi Setiawan</p>
                                    <p class="text-[10px] text-on-surface-variant">ID: #9421</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-surface-container-high/50 rounded flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-xl">backpack</span>
                                </div>
                                <div>
                                    <p class="text-sm text-on-surface">Eiger Equator 45L</p>
                                    <p class="text-[10px] text-on-surface-variant">Carrier</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="text-xs">
                                <p class="font-medium text-on-surface">12 May - 15 May</p>
                                <p class="text-on-surface-variant text-[10px]">3 Days Total</p>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <span
                                class="px-3 py-1 rounded text-[10px] font-bold bg-secondary-container/30 text-on-secondary-container uppercase">Active</span>
                        </td>
                        <td class="px-8 py-4 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-1.5 hover:bg-surface-container-high rounded text-on-surface-variant"
                                    title="Details"><span
                                        class="material-symbols-outlined text-lg">visibility</span></button>
                                <button class="p-1.5 hover:bg-surface-container-high rounded text-on-surface-variant"
                                    title="Message"><span
                                        class="material-symbols-outlined text-lg">chat_bubble</span></button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-container/20 transition-colors group">
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded bg-surface-variant/50 text-on-surface-variant flex items-center justify-center font-bold text-xs">
                                    BN</div>
                                <div>
                                    <p class="text-sm font-semibold text-on-surface">Budi Nugraha</p>
                                    <p class="text-[10px] text-on-surface-variant">ID: #9420</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-surface-container-high/50 rounded flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-xl">tent</span>
                                </div>
                                <div>
                                    <p class="text-sm text-on-surface">Consina Magnum 4</p>
                                    <p class="text-[10px] text-on-surface-variant">Tent</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="text-xs">
                                <p class="font-medium text-on-surface">14 May - 16 May</p>
                                <p class="text-on-surface-variant text-[10px]">2 Days Total</p>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <span
                                class="px-3 py-1 rounded text-[10px] font-bold bg-surface-variant text-on-surface-variant uppercase">Pending</span>
                        </td>
                        <td class="px-8 py-4 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button
                                    class="p-1.5 hover:bg-surface-container-high rounded text-on-surface-variant"><span
                                        class="material-symbols-outlined text-lg">visibility</span></button>
                                <button
                                    class="p-1.5 hover:bg-surface-container-high rounded text-on-surface-variant"><span
                                        class="material-symbols-outlined text-lg">chat_bubble</span></button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-container/20 transition-colors group">
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded bg-surface-container-high text-secondary flex items-center justify-center font-bold text-xs">
                                    CD</div>
                                <div>
                                    <p class="text-sm font-semibold text-on-surface">Citra Dewi</p>
                                    <p class="text-[10px] text-on-surface-variant">ID: #9419</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-surface-container-high/50 rounded flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-xl">hiking</span>
                                </div>
                                <div>
                                    <p class="text-sm text-on-surface">Naturehike Cloud Up</p>
                                    <p class="text-[10px] text-on-surface-variant">Ultralight Tent</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="text-xs">
                                <p class="font-medium text-on-surface">10 May - 12 May</p>
                                <p class="text-on-surface-variant text-[10px]">2 Days Total</p>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <span
                                class="px-3 py-1 rounded text-[10px] font-bold bg-surface-container-high text-on-surface-variant/70 uppercase">Completed</span>
                        </td>
                        <td class="px-8 py-4 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button
                                    class="p-1.5 hover:bg-surface-container-high rounded text-on-surface-variant"><span
                                        class="material-symbols-outlined text-lg">visibility</span></button>
                                <button
                                    class="p-1.5 hover:bg-surface-container-high rounded text-on-surface-variant"><span
                                        class="material-symbols-outlined text-lg">chat_bubble</span></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
