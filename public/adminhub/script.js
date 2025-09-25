const allSideMenu = document.querySelectorAll('#sidebar .side-menu.top li a');

allSideMenu.forEach(item=> {
	const li = item.parentElement;

	item.addEventListener('click', function () {
		allSideMenu.forEach(i=> {
			i.parentElement.classList.remove('active');
		})
		li.classList.add('active');
	})
});




// TOGGLE SIDEBAR
const menuBar = document.querySelector('#content nav .bx.bx-menu');
const sidebar = document.getElementById('sidebar');

menuBar.addEventListener('click', function () {
	sidebar.classList.toggle('hide');
})






// Search removed in navbar; safely no-op




if(window.innerWidth < 768) {
	sidebar.classList.add('hide');
}


// No need to manage search on resize


const switchMode = document.getElementById('switch-mode');

switchMode.addEventListener('change', function () {
	if(this.checked) {
		document.body.classList.add('dark');
	} else {
		document.body.classList.remove('dark');
	}
})

// Load statistic summary from API to match dashboard
document.addEventListener('DOMContentLoaded', async function() {
    try {
        const resp = await fetch('/api/stats');
        const stats = await resp.json();
        const setText = (id, value) => { const el = document.getElementById(id); if (el) el.textContent = String(value ?? 0); };
        setText('total-cases', stats.total);
        setText('active-cases', stats.active);
        setText('recovered-cases', stats.recovered);
        setText('deceased-cases', stats.deceased);
    } catch (e) {
        // fallback to zeros
        ['total-cases','active-cases','recovered-cases','deceased-cases'].forEach(id => {
            const el = document.getElementById(id); if (el) el.textContent = '0';
        });
    }

    // load recent cases
    async function loadRecentCases() {
        const tbody = document.getElementById('recent-cases-body');
        if (!tbody) return;
        try {
            const res = await fetch('/api/recent-cases?limit=10');
            const rows = await res.json();
            if (!Array.isArray(rows) || rows.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4">Tidak ada data.</td></tr>';
                return;
            }
            const statusClass = (s) => {
                const v = String(s || '').toLowerCase();
                if (v === 'active') return 'completed';
                if (v === 'treatment') return 'process';
                if (v === 'recovered') return 'pending';
                if (v === 'deceased') return 'pending';
                return 'pending';
            };
            tbody.innerHTML = rows.map(r => {
                const when = r.diagnosis_date || '';
                const st = r.status || '';
                const loc = r.subdistrict || '';
                return '<tr>'+
                    '<td>' + (r.patient_name || '-') + '</td>'+
                    '<td>' + when + '</td>'+
                    '<td><span class="status ' + statusClass(st) + '">' + st + '</span></td>'+
                    '<td>' + loc + '</td>'+
                '</tr>';
            }).join('');
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="4">Gagal memuat data.</td></tr>';
        }
    }

    loadRecentCases();
    const refresh = document.getElementById('refresh-cases');
    refresh && refresh.addEventListener('click', loadRecentCases);
});


