<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="{{ csrf_token() }}" name="csrf-token"/>
<title>The Serene Concierge - Dashboard</title>
<!-- Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Manrope:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-tertiary-container": "#4d6050",
                    "outline": "#6e7d82",
                    "on-primary-fixed-variant": "#476152",
                    "on-surface": "#263539",
                    "on-secondary-container": "#395663",
                    "secondary-fixed": "#c9e7f7",
                    "on-error": "#fff7f6",
                    "surface-dim": "#cddde2",
                    "on-error-container": "#6e0a12",
                    "error-dim": "#67040d",
                    "surface-tint": "#4a6556",
                    "primary-fixed-dim": "#bedbc8",
                    "error-container": "#fa746f",
                    "surface": "#f4fafd",
                    "primary": "#4a6556",
                    "tertiary-dim": "#455848",
                    "tertiary": "#506454",
                    "surface-container-high": "#ddeaef",
                    "secondary-fixed-dim": "#bbd9e9",
                    "on-tertiary-fixed": "#3b4e3f",
                    "secondary-container": "#c9e7f7",
                    "background": "#f4fafd",
                    "outline-variant": "#a5b5b9",
                    "on-primary-fixed": "#2b4537",
                    "on-background": "#263539",
                    "primary-fixed": "#ccead6",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary": "#e9ffea",
                    "secondary": "#466370",
                    "on-secondary-fixed-variant": "#435f6d",
                    "on-primary": "#e6ffee",
                    "on-secondary": "#f3faff",
                    "tertiary-fixed": "#e3f9e4",
                    "primary-dim": "#3e594a",
                    "error": "#a83836",
                    "surface-container-highest": "#d5e5ea",
                    "surface-variant": "#d5e5ea",
                    "on-secondary-fixed": "#264350",
                    "tertiary-fixed-dim": "#d5ebd6",
                    "tertiary-container": "#e3f9e4",
                    "surface-container-low": "#ebf5f9",
                    "surface-bright": "#f4fafd",
                    "on-primary-container": "#3d5749",
                    "inverse-primary": "#dffeea",
                    "on-tertiary-fixed-variant": "#576b5a",
                    "surface-container": "#e4f0f4",
                    "inverse-surface": "#080f11",
                    "inverse-on-surface": "#979ea0",
                    "on-surface-variant": "#536266",
                    "primary-container": "#ccead6",
                    "secondary-dim": "#3a5764"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "fontFamily": {
                    "headline": ["Manrope"],
                    "body": ["Inter"],
                    "label": ["Inter"]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, .display-font {
            font-family: 'Manrope', sans-serif;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #d5e5ea;
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-background text-on-surface min-h-screen">
<!-- SideNavBar (Shared Component) -->
<aside class="h-screen w-64 fixed left-0 top-0 border-r-0 bg-[#ebf5f9] dark:bg-slate-900 flex flex-col py-8 z-[60]">
<div class="px-8 mb-10 flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined" data-icon="apartment">apartment</span>
</div>
<div>
<h2 class="text-2xl font-bold text-[#4a6556] tracking-tighter">The Serene</h2>
<p class="text-[10px] uppercase tracking-[0.2em] text-on-surface-variant font-semibold">Concierge Desk</p>
</div>
</div>
<nav class="flex-1 flex flex-col">
<!-- Active: Dashboard -->
<a class="text-[#4a6556] dark:text-[#bedbc8] font-bold bg-[#ffffff] dark:bg-slate-800 rounded-l-full ml-4 pl-4 py-3 flex items-center gap-3 transition-all duration-150 active:scale-95" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-manrope text-sm tracking-wide font-medium">Dashboard</span>
</a>
<a class="text-[#263539] dark:text-slate-400 hover:text-[#4a6556] px-8 py-3 transition-colors flex items-center gap-3 font-manrope text-sm tracking-wide font-medium hover:bg-[#f4fafd] dark:hover:bg-slate-800/50" href="#">
<span class="material-symbols-outlined" data-icon="database">database</span>
<span>Master Data</span>
</a>
<a class="text-[#263539] dark:text-slate-400 hover:text-[#4a6556] px-8 py-3 transition-colors flex items-center gap-3 font-manrope text-sm tracking-wide font-medium hover:bg-[#f4fafd] dark:hover:bg-slate-800/50" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span>Setting Hotel</span>
</a>
<a class="text-[#263539] dark:text-slate-400 hover:text-[#4a6556] px-8 py-3 transition-colors flex items-center gap-3 font-manrope text-sm tracking-wide font-medium hover:bg-[#f4fafd] dark:hover:bg-slate-800/50" href="#">
<span class="material-symbols-outlined" data-icon="assessment">assessment</span>
<span>Laporan</span>
</a>
</nav>
<div class="mt-auto px-4 flex flex-col gap-1">
<a class="text-[#263539] dark:text-slate-400 hover:text-[#4a6556] px-4 py-3 transition-colors flex items-center gap-3 font-manrope text-sm tracking-wide font-medium rounded-lg hover:bg-[#f4fafd] dark:hover:bg-slate-800/50" href="#">
<span class="material-symbols-outlined" data-icon="help">help</span>
<span>Support</span>
</a>
<a class="text-[#263539] dark:text-slate-400 hover:text-error px-4 py-3 transition-colors flex items-center gap-3 font-manrope text-sm tracking-wide font-medium rounded-lg hover:bg-[#f4fafd] dark:hover:bg-slate-800/50" href="#">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span>Logout</span>
</a>
</div>
</aside>
<!-- TopNavBar (Shared Component) -->
<header class="fixed top-0 right-0 w-[calc(100%-16rem)] z-50 bg-[#f4fafd]/80 dark:bg-slate-950/80 backdrop-blur-md flex justify-between items-center px-12 py-4">
<div class="flex items-center gap-6 flex-1">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline-variant" data-icon="search">search</span>
<input class="w-full bg-surface-container-low border-none rounded-xl py-2.5 pl-12 pr-4 text-sm focus:ring-2 focus:ring-primary/20 placeholder:text-outline-variant transition-all" placeholder="Search reservations, rooms, or guests..." type="text"/>
</div>
</div>
<div class="flex items-center gap-8">
<div class="flex items-center gap-4 text-on-surface-variant">
<button class="hover:text-primary transition-colors p-1 rounded-full hover:bg-surface-container">
<span class="material-symbols-outlined" data-icon="schedule">schedule</span>
</button>
<div class="text-sm font-semibold font-inter">2:45 PM</div>
<div class="w-px h-4 bg-outline-variant/30"></div>
<button class="relative hover:text-primary transition-colors p-1 rounded-full hover:bg-surface-container">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
<span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span>
</button>
</div>
<div class="flex items-center gap-3 pl-4">
<div class="text-right">
<p class="text-sm font-bold text-on-surface">Elena Vance</p>
<p class="text-[10px] text-on-surface-variant font-medium">Front Desk Manager</p>
</div>
<div class="w-10 h-10 rounded-full border-2 border-primary-fixed-dim p-0.5 overflow-hidden">
<img alt="User Profile" class="w-full h-full object-cover rounded-full" data-alt="Close-up portrait of a professional woman with a friendly expression in a brightly lit office setting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAlf4dXfpvqo2yu1lpQBn2F0Nr15m6KVSck_41Z5mcI5CFXgGjKLSIYYN33q2Zl8RsO2Xt5tsOM83D5FAVEUP9OqTwXuPDbgdzKTfXnj2iHrwZJCKsgx_eJ7oormKaa40o0VooOdWQym7efJRos_6p094DEmi9aOw-NSj3WsX1q-NY8fbFr4HAdDLekmrqy66En4CduRt6GvTI9aaTF90EG1cyRTjQ3IGAqMeJjzUi5MHxfiPE0IUh-L8OLiPSosqhoHHbXiiDG5DY"/>
</div>
</div>
</div>
</header>
<!-- Main Content -->
<main class="ml-64 pt-24 px-12 pb-12">
<!-- Header Section -->
<section class="flex justify-between items-end mb-10">
<div>
<h1 class="text-4xl font-extrabold tracking-tight text-on-surface mb-2">Room Inventory</h1>
<p class="text-on-surface-variant font-medium">Manage and monitor hotel room status in real-time.</p>
</div>
<div class="flex gap-3">
<button class="flex items-center gap-2 px-6 py-3 rounded-full bg-secondary-container text-on-secondary-container font-semibold text-sm hover:opacity-90 transition-all active:scale-95">
<span class="material-symbols-outlined text-lg" data-icon="print">print</span>
                    Print Report
                </button>
<button class="flex items-center gap-2 px-8 py-3 rounded-full bg-primary text-on-primary font-bold text-sm shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 transition-all active:scale-95 bg-gradient-to-br from-primary to-primary-dim">
<span class="material-symbols-outlined text-lg" data-icon="add">add</span>
                    Create Entry
                </button>
</div>
</section>
<!-- Stats Overview (Asymmetric Bento Style) -->
<section class="grid grid-cols-12 gap-6 mb-12">
<div class="col-span-12 md:col-span-4 bg-surface-container-lowest p-8 rounded-[2rem] flex flex-col justify-between group cursor-pointer border border-transparent hover:border-primary-fixed-dim transition-all">
<div class="flex justify-between items-start mb-6">
<div class="p-3 bg-tertiary-container rounded-2xl text-on-tertiary-container">
<span class="material-symbols-outlined text-3xl" data-icon="bed" style="font-variation-settings: 'FILL' 1;">bed</span>
</div>
<span class="text-xs font-bold uppercase tracking-widest text-outline">Today</span>
</div>
<div>
<h3 class="text-5xl font-extrabold display-font text-on-surface tracking-tighter mb-1" id="occupancy-rate">--%</h3>
<p class="text-on-surface-variant font-semibold">Occupancy Rate</p>
</div>
</div>
<div class="col-span-12 md:col-span-8 bg-surface-container-low p-8 rounded-[2rem] flex items-center gap-8 relative overflow-hidden">
<div class="flex-1 z-10">
<h3 class="text-2xl font-bold mb-2">Weekend Surge Expected</h3>
<p class="text-on-surface-variant leading-relaxed max-w-md">Upcoming peak season starts in 48 hours. Ensure all Master Suite amenities are fully stocked and checked by housekeeping.</p>
</div>
<div class="hidden lg:block w-48 h-48 bg-primary/10 rounded-full blur-3xl absolute -right-10 -bottom-10"></div>
<div class="z-10 bg-surface-container-lowest p-6 rounded-3xl shadow-sm min-w-[200px]">
<p class="text-[10px] uppercase font-bold text-outline mb-4">Live Check-ins</p>
<div class="flex -space-x-3">
<img alt="Guest" class="w-10 h-10 rounded-full border-2 border-white object-cover" data-alt="Man in smart casual attire smiling" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB1wRnZFkrL6xSt74R0-of2Io0Ge7xq6CI7GOQ0t5bSCb8UKYpYuhfiJqoaaLTnQqB9Krvt8_JSFA5XUsJDg6RnlOFcklNEU56epn2A6ujicxntxnEFmiHlSUomu6I3JHhxz2FK6LWDEsSYScIfjwSNfWZU77KF9OSNk9Cn1AoYCPSRRDJQGt9Yc7pBUJ4h5oqX7nHfjEN0CWz71UrlMgpKgdBfCkdOlsBXNhcKG0NAGGgOPCJ-TUugtj8O84KWde5F4nk_bOADhuA"/>
<img alt="Guest" class="w-10 h-10 rounded-full border-2 border-white object-cover" data-alt="Smiling young woman with business professional look" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGW7YPuNmakPWH90xaym7UQcug_8ux5FjfpWD_7PAOY4Mpo1FNFsuvKs-Th1bQXMWwpdcGxaI1vstmmpeo7VMivT5CxfyJ5Kt9dm6v_FH_VAcUIOFRq_HzdzScAjQQp83TVtaDfmIMyUoEIaoIYi0qF5_GBXlU1TLeRsLzbEb_H41nvwlaLSiHZMhb4nyiP750PWBlg-ONw8MuIk_XBwhkPbBjOTwKXe7t6LoNz8vGzo19mACidyiuRt03SjN-Xghv_1vs7OLZifo"/>
<img alt="Guest" class="w-10 h-10 rounded-full border-2 border-white object-cover" data-alt="Portrait of a young man with glasses and creative style" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBiIvCxaRZSgRL-i3xmrtSbEbgKqWNjfIerYXvrvKM9wlVkhbaYmo-lOWGNcTlCbx9-SbfjeL9cr54ls5d8QhWCpBzaEssHjrM5GJWwIG3WlD2oWe_0vvCe0n20w2ljAncFhJY4Uxh8sawBprBppcO8oH_NXjr1dMi1-zxO93-ELsN-E49At5_QbEZPYnsSFehHtUyP2XGwwD_ao0Y5LQwrIg_1mEWqILvhbhErSKgdULLj3EByW4rxHjBdsG7YxrCb6DCet9zIh2s"/>
<div class="w-10 h-10 rounded-full border-2 border-white bg-surface-container-highest flex items-center justify-center text-[10px] font-bold">+12</div>
</div>
</div>
</div>
</section>
<!-- Table Filters -->
<section class="flex flex-wrap items-center justify-between gap-4 mb-6">
<div class="flex items-center gap-2">
<button class="px-5 py-2.5 rounded-xl bg-surface-container-highest text-on-surface text-sm font-semibold flex items-center gap-2 transition-colors hover:bg-outline-variant/20">
<span class="material-symbols-outlined text-lg" data-icon="filter_list">filter_list</span>
                    All Types
                </button>
<button class="px-5 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface-variant text-sm font-semibold flex items-center gap-2 border border-outline-variant/20 hover:bg-surface-container-low transition-colors">
                    Status: All
                </button>
</div>
<div class="flex items-center gap-4">
<p class="text-xs font-medium text-on-surface-variant" id="pagination-info">Showing 0 of 0 entries</p>
<div class="flex border border-outline-variant/20 rounded-xl overflow-hidden bg-surface-container-lowest">
<button class="p-2 border-r border-outline-variant/10 hover:bg-surface-container transition-colors disabled:opacity-30" id="prev-btn-top"><span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span></button>
<button class="p-2 hover:bg-surface-container transition-colors disabled:opacity-30" id="next-btn-top"><span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span></button>
</div>
</div>
</section>
<!-- Modern Table -->
<div class="bg-surface-container-lowest rounded-[1.5rem] overflow-hidden shadow-[0_32px_64px_-12px_rgba(38,53,57,0.06)] border border-outline-variant/5">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low/50">
<th class="py-5 px-8 w-10">
<input class="rounded-md border-outline-variant text-primary focus:ring-primary/20 w-4 h-4" id="select-all" type="checkbox"/>
</th>
<th class="py-5 px-6 text-xs uppercase tracking-widest font-bold text-outline">Room Info</th>
<th class="py-5 px-6 text-xs uppercase tracking-widest font-bold text-outline">Type</th>
<th class="py-5 px-6 text-xs uppercase tracking-widest font-bold text-outline">Floor</th>
<th class="py-5 px-6 text-xs uppercase tracking-widest font-bold text-outline">Status</th>
<th class="py-5 px-6 text-xs uppercase tracking-widest font-bold text-outline text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container/30" id="room-table-body">
    <!-- Content injected via JS -->
</tbody>
</table>
<!-- Pagination Footer -->
<div class="py-6 px-8 bg-surface-container-low/30 flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="text-xs font-semibold text-on-surface-variant">Rows per page:</span>
<select class="bg-transparent border-none text-xs font-bold text-on-surface focus:ring-0 cursor-pointer">
<option>10</option>
<option>25</option>
<option>50</option>
</select>
</div>
<div class="flex items-center gap-6">
<span class="text-xs font-semibold text-on-surface-variant" id="pagination-range">-- of --</span>
<div class="flex gap-2">
<button class="w-8 h-8 rounded-lg flex items-center justify-center bg-surface-container-highest text-on-surface-variant hover:bg-primary hover:text-on-primary transition-colors disabled:opacity-30" id="prev-btn-bottom">
<span class="material-symbols-outlined text-sm" data-icon="chevron_left">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center bg-surface-container-highest text-on-surface-variant hover:bg-primary hover:text-on-primary transition-colors disabled:opacity-30" id="next-btn-bottom">
<span class="material-symbols-outlined text-sm" data-icon="chevron_right">chevron_right</span>
</button>
</div>
</div>
</div>
</div>
</main>
<!-- Floating Action Button (Only on top-level task views) -->
<button class="fixed bottom-12 right-12 w-16 h-16 rounded-full bg-primary text-on-primary shadow-2xl flex items-center justify-center group active:scale-90 duration-150 transition-all z-50">
<span class="material-symbols-outlined text-3xl transition-transform group-hover:rotate-90" data-icon="add">add</span>
</button>
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let currentPage = 1;
    let selectedRooms = [];

    async function fetchStats() {
        try {
            const response = await fetch('/api/dashboard-stats');
            const data = await response.json();
            document.getElementById('occupancy-rate').innerText = data.occupancy_rate + '%';
        } catch (error) {
            console.error('Error fetching stats:', error);
        }
    }

    async function fetchRooms(page = 1) {
        try {
            const response = await fetch(`/api/rooms?page=${page}`);
            const data = await response.json();
            
            const tbody = document.getElementById('room-table-body');
            tbody.innerHTML = '';
            
            data.data.forEach(room => {
                const tr = document.createElement('tr');
                tr.className = 'group hover:bg-surface-container transition-colors cursor-pointer';
                
                let statusClass = '';
                let dotClass = '';
                if (room.status === 'Available') {
                    statusClass = 'bg-tertiary-container text-on-tertiary-container';
                    dotClass = 'bg-tertiary';
                } else if (room.status === 'Occupied') {
                    statusClass = 'bg-secondary-container text-on-secondary-container';
                    dotClass = 'bg-secondary';
                } else {
                    statusClass = 'bg-error-container text-on-error-container';
                    dotClass = 'bg-error';
                }

                tr.innerHTML = `
                    <td class="py-6 px-8">
                        <input class="room-checkbox rounded-md border-outline-variant text-primary focus:ring-primary/20 w-4 h-4" type="checkbox" value="${room.id}" ${selectedRooms.includes(room.id) ? 'checked' : ''}>
                    </td>
                    <td class="py-6 px-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-surface-container-high flex items-center justify-center text-primary font-bold text-lg">${room.room_number}</div>
                            <div>
                                <p class="font-bold text-on-surface">${room.name}</p>
                                <p class="text-xs text-on-surface-variant">${room.description}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-6 px-6">
                        <span class="text-sm font-medium text-on-surface px-3 py-1 bg-surface-container rounded-lg">${room.type}</span>
                    </td>
                    <td class="py-6 px-6">
                        <span class="text-sm font-semibold text-on-surface">${room.floor}</span>
                    </td>
                    <td class="py-6 px-6">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full ${statusClass} text-[11px] font-bold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full ${dotClass}"></span>
                            ${room.status}
                        </span>
                    </td>
                    <td class="py-6 px-6 text-right">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="edit-btn w-10 h-10 rounded-xl bg-surface-container-highest text-on-surface flex items-center justify-center hover:bg-primary hover:text-on-primary transition-all active:scale-90" onclick="editRoom(${room.id})">
                                <span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
                            </button>
                            <button class="delete-btn w-10 h-10 rounded-xl bg-surface-container-highest text-error flex items-center justify-center hover:bg-error-container hover:text-on-error-container transition-all active:scale-90" onclick="deleteRoom(${room.id})">
                                <span class="material-symbols-outlined text-lg" data-icon="delete">delete</span>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });

            // Update Pagination Info
            document.getElementById('pagination-info').innerText = `Showing ${data.from}-${data.to} of ${data.total} entries`;
            document.getElementById('pagination-range').innerText = `${data.from}-${data.to} of ${data.total}`;
            
            // Handle Buttons
            const prevBtns = [document.getElementById('prev-btn-top'), document.getElementById('prev-btn-bottom')];
            const nextBtns = [document.getElementById('next-btn-top'), document.getElementById('next-btn-bottom')];
            
            prevBtns.forEach(btn => {
                btn.disabled = !data.prev_page_url;
                btn.onclick = () => { if(data.prev_page_url) { currentPage--; fetchRooms(currentPage); } };
            });
            
            nextBtns.forEach(btn => {
                btn.disabled = !data.next_page_url;
                btn.onclick = () => { if(data.next_page_url) { currentPage++; fetchRooms(currentPage); } };
            });

            // Re-attach checkbox events
            attachCheckboxEvents();

        } catch (error) {
            console.error('Error fetching rooms:', error);
        }
    }

    function attachCheckboxEvents() {
        const checkboxes = document.querySelectorAll('.room-checkbox');
        const selectAll = document.getElementById('select-all');

        checkboxes.forEach(cb => {
            cb.onchange = (e) => {
                const id = parseInt(e.target.value);
                if (e.target.checked) {
                    if (!selectedRooms.includes(id)) selectedRooms.push(id);
                } else {
                    selectedRooms = selectedRooms.filter(rid => rid !== id);
                }
                updateSelectAllState();
            };
        });

        selectAll.onchange = (e) => {
            checkboxes.forEach(cb => {
                cb.checked = e.target.checked;
                const id = parseInt(cb.value);
                if (e.target.checked) {
                    if (!selectedRooms.includes(id)) selectedRooms.push(id);
                } else {
                    selectedRooms = selectedRooms.filter(rid => rid !== id);
                }
            });
        };
    }

    function updateSelectAllState() {
        const checkboxes = document.querySelectorAll('.room-checkbox');
        const selectAll = document.getElementById('select-all');
        const allChecked = Array.from(checkboxes).every(cb => cb.checked);
        selectAll.checked = checkboxes.length > 0 && allChecked;
    }

    async function deleteRoom(id) {
        if (!confirm('Are you sure you want to delete this room?')) return;
        
        try {
            const response = await fetch(`/api/rooms/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });
            if (response.ok) {
                fetchRooms(currentPage);
                fetchStats();
            }
        } catch (error) {
            console.error('Error deleting room:', error);
        }
    }

    function editRoom(id) {
        alert('Edit functionality not implemented yet. (ID: ' + id + ')');
    }

    // Initial Load
    document.addEventListener('DOMContentLoaded', () => {
        fetchStats();
        fetchRooms();
    });
</script>
</body></html>