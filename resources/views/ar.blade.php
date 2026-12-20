<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>SmartSpace AR</title>
    <script src="https://aframe.io/releases/1.5.0/aframe.min.js"></script>
    <script src="https://raw.githack.com/AR-js-org/AR.js/master/aframe/build/aframe-ar.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            margin: 0;
            overflow: hidden;
            font-family: system-ui, -apple-system, sans-serif;
            background: #020617;
        }
        .hud-panel {
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(56, 189, 248, 0.35);
            box-shadow: 0 0 24px rgba(14, 165, 233, 0.15);
        }
        #ar-overlay {
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        #ar-overlay.hidden-hud {
            opacity: 0;
            pointer-events: none;
            transform: scale(0.98);
        }
        #ar-overlay.visible-hud {
            opacity: 1;
            pointer-events: auto;
            transform: scale(1);
        }
    </style>
</head>
<body class="text-slate-100">
    <!-- Top Bar -->
    <header class="fixed top-3 left-3 right-3 z-30 hud-panel rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="font-bold text-sky-400 tracking-wide">SmartSpace AR</span>
            <span id="roomBadge" class="text-xs px-2.5 py-0.5 rounded-full bg-slate-800 border border-slate-700 text-slate-300">
                NO ROOM LOADED
            </span>
        </div>

        <div class="flex items-center gap-2">
            <select id="roomCodeSelect"
                    class="px-3 py-1.5 rounded-lg bg-slate-900/90 border border-slate-700 text-sm text-white focus:outline-none focus:border-sky-400">
                <option value="">Select a room...</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->room_code }}" {{ strtoupper($roomCode ?? '') === strtoupper($room->room_code) ? 'selected' : '' }}>
                        {{ $room->room_name }} ({{ $room->room_code }})
                    </option>
                @endforeach
            </select>
        </div>

        <div id="status" class="text-xs text-slate-300">
            Point camera at the HPD AR marker
        </div>
    </header>

    <!-- Futuristic AR HUD Overlay (appears when Hiro marker is detected) -->
    <div id="ar-overlay" class="hidden-hud fixed inset-0 z-20 overflow-y-auto flex flex-col justify-start md:justify-between gap-4 p-4 pt-36 sm:pt-24 pb-16">
        <!-- Room Header + Photos -->
        <div class="mx-auto hud-panel rounded-xl px-4 sm:px-6 py-3 text-center w-full max-w-4xl shrink-0">
            <div class="text-xs uppercase tracking-widest text-sky-400 font-semibold">Lokasi / Room</div>
            <h1 id="hud-room-name" class="text-xl sm:text-2xl font-bold text-white tracking-wide mt-0.5">
                -
            </h1>
            <p id="hud-room-location" class="text-xs text-slate-300 mt-0.5">-</p>
            <div id="hud-room-photos" class="mt-3 flex items-center justify-start sm:justify-center gap-2.5 overflow-x-auto pb-1"></div>
        </div>

        <!-- Left (PIC) & Right (Equipment) Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end max-w-6xl w-full mx-auto">
            <!-- Person In Charge (PIC) -->
            <div class="hud-panel rounded-xl p-4 pointer-events-auto">
                <div class="flex items-center justify-between border-b border-sky-500/25 pb-2 mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-sky-400">Person In Charge (PIC)</span>
                    <span class="text-[11px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        Bertugas
                    </span>
                </div>
                <div class="space-y-1.5 text-sm">
                    <div>
                        <span class="text-slate-400 text-xs block">Nama</span>
                        <span id="hud-pic-name" class="font-semibold text-white">-</span>
                    </div>
                    <div>
                        <span class="text-slate-400 text-xs block">Jawatan</span>
                        <span id="hud-pic-role" class="text-slate-200">-</span>
                    </div>
                    <div>
                        <span class="text-slate-400 text-xs block">No. Telefon Pejabat / Extension</span>
                        <span id="hud-pic-phone" class="font-mono text-sky-300">-</span>
                    </div>
                </div>
            </div>

            <!-- Available Equipment -->
            <div class="hud-panel rounded-xl p-4 pointer-events-auto">
                <div class="flex items-center justify-between border-b border-sky-500/25 pb-2 mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-sky-400">Peralatan Tersedia / Equipment</span>
                    <span id="hud-equipment-count" class="text-xs text-slate-300">0 items</span>
                </div>
                <div id="hud-equipment-list" class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto pr-1">
                    <div class="text-xs text-slate-400">Waiting for room data...</div>
                </div>
            </div>
        </div>
    </div>

    <!-- A-Frame + AR.js Scene -->
    <a-scene embedded arjs="sourceType: webcam; debugUIEnabled: false;">
        <a-marker type="pattern" url="/markers/hpd-marker.patt" id="ar-marker">
            <!-- Subtle cyan AR reticle on the marker -->
            <a-ring color="#38bdf8" radius-inner="0.65" radius-outer="0.72" rotation="-90 0 0" opacity="0.85"></a-ring>
        </a-marker>
        <a-entity camera></a-entity>
    </a-scene>

    <script>
        const PIC_DIRECTORY = {
            BTT: {
                name: 'Kashifah binti Mohd Yusop',
                role: 'Setiausaha Pejabat',
                phone: '06-6487333 / 242'
            },
            DM: {
                name: 'Nurshuhaida binti Bakhtiar Azam',
                role: 'Pembantu Tadbir (P/O) N19',
                phone: '06-6487333 / 530'
            },
            BG: {
                name: 'Nurshuhaida binti Bakhtiar Azam',
                role: 'Pembantu Tadbir (P/O) N19',
                phone: '06-6487333 / 530'
            },
            BTK: {
                name: 'Saifulhisham bin Jumelan',
                role: 'Penolong Pegawai Teknologi Maklumat',
                phone: '06-6487333 / 528'
            }
        };

        const ROOM_PHOTOS = {
            BG: [
                '/images/rooms/bilik gerakan/1.jpeg',
                '/images/rooms/bilik gerakan/2.jpeg'
            ],
            BTT: [
                '/images/rooms/bilik tanjung tuan/1.jpeg',
                '/images/rooms/bilik tanjung tuan/2.jpeg',
                '/images/rooms/bilik tanjung tuan/3.jpeg'
            ],
            BTK: [
                '/images/rooms/bilik teluk kemang/1.jpeg',
                '/images/rooms/bilik teluk kemang/2.jpeg'
            ],
            DM: [
                '/images/rooms/dewan mutiara/1.jpeg',
                '/images/rooms/dewan mutiara/2.jpeg',
                '/images/rooms/dewan mutiara/3.jpeg'
            ]
        };

        const select = document.getElementById('roomCodeSelect');
        const statusEl = document.getElementById('status');
        const roomBadge = document.getElementById('roomBadge');
        const overlay = document.getElementById('ar-overlay');
        const marker = document.getElementById('ar-marker');

        const hudRoomName = document.getElementById('hud-room-name');
        const hudRoomLocation = document.getElementById('hud-room-location');
        const hudRoomPhotos = document.getElementById('hud-room-photos');
        const hudPicName = document.getElementById('hud-pic-name');
        const hudPicRole = document.getElementById('hud-pic-role');
        const hudPicPhone = document.getElementById('hud-pic-phone');
        const hudEqCount = document.getElementById('hud-equipment-count');
        const hudEqList = document.getElementById('hud-equipment-list');

        marker.addEventListener('markerFound', () => {
            overlay.classList.remove('hidden-hud');
            overlay.classList.add('visible-hud');
            statusEl.textContent = 'HPD marker detected • Active Tracking';
        });

        marker.addEventListener('markerLost', () => {
            overlay.classList.remove('visible-hud');
            overlay.classList.add('hidden-hud');
            statusEl.textContent = 'Point camera at the HPD AR marker';
        });

        async function loadRoom(code) {
            if (!code) return;
            const upperCode = code.toUpperCase();
            statusEl.textContent = `Loading ${upperCode}...`;

            try {
                const res = await fetch(`/api/rooms/code/${encodeURIComponent(upperCode)}`);
                const json = await res.json();

                if (!res.ok || !json.success) {
                    roomBadge.textContent = 'NOT FOUND';
                    statusEl.textContent = json.message || 'Room not found.';
                    return;
                }

                const room = json.data;
                const equipment = room.equipment || [];
                const fallbackPic = PIC_DIRECTORY[upperCode] || {};
                const pic = {
                    name: room.pic_name || fallbackPic.name || 'Not assigned',
                    role: room.pic_role || fallbackPic.role || '-',
                    phone: room.pic_phone || fallbackPic.phone || '-'
                };

                roomBadge.textContent = `${room.room_name} • LOADED`;
                roomBadge.className = 'text-xs px-2.5 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-300';

                hudRoomName.textContent = room.room_name || upperCode;
                hudRoomLocation.textContent = room.location || room.description || 'Kompleks Pengurusan, HPD';

                const photos = ROOM_PHOTOS[upperCode] || [];
                hudRoomPhotos.innerHTML = photos.map(src =>
                    `<img src="${encodeURI(src)}" alt="${room.room_name}" class="h-28 w-44 sm:h-36 sm:w-56 shrink-0 object-cover rounded-lg border border-sky-400/50 shadow-md">`
                ).join('');

                hudPicName.textContent = pic.name;
                hudPicRole.textContent = pic.role;
                hudPicPhone.textContent = pic.phone;

                hudEqCount.textContent = `${equipment.length} items`;

                if (equipment.length === 0) {
                    hudEqList.innerHTML = '<div class="text-xs text-slate-400 col-span-2">No active equipment in this room.</div>';
                } else {
                    hudEqList.innerHTML = equipment.map(e => {
                        const badgeColor = e.condition === 'Good'
                            ? 'text-emerald-300'
                            : (e.condition === 'Under Maintenance' ? 'text-amber-300' : 'text-rose-300');

                        return `
                            <div class="rounded-lg bg-slate-900/80 border border-slate-700/80 px-3 py-2">
                                <div class="text-xs font-semibold text-white truncate">${e.equipment_name}</div>
                                <div class="text-[11px] text-slate-300 mt-0.5">
                                    ${e.quantity} unit • <span class="${badgeColor}">${e.condition}</span>
                                </div>
                            </div>
                        `;
                    }).join('');
                }

                statusEl.textContent = `Loaded ${room.room_name}. Point camera at marker`;
            } catch (err) {
                statusEl.textContent = 'Error fetching room data.';
                console.error(err);
            }
        }

        select.addEventListener('change', () => {
            if (select.value) {
                loadRoom(select.value);
            }
        });

        if (select.value) {
            loadRoom(select.value);
        }
    </script>
</body>
</html>
