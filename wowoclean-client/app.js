const api = axios.create({
    baseURL: "http://127.0.0.1:8000/api"
});

function load() {
    api.get('/containers')
    .then(res => {
        let html = '';
        let total = 0;

        res.data.forEach(c => {
            total += c.weight_kg;

            html += `
            <div class="card">
                <b>${c.container_id}</b><br>
                ${c.waste_type} - ${c.weight_kg}kg - ${c.status}
                <br>
                <button onclick="archive('${c.container_id}')">Archive</button>
                <button onclick="del('${c.container_id}')">Delete</button>
            </div>
            `;
        });

        document.getElementById('list').innerHTML = html;
        document.getElementById('total').innerText = total;
    });
}

function add() {
    api.post('/containers', {
        container_id: document.getElementById('cid').value,
        waste_type: document.getElementById('type').value,
        weight_kg: parseInt(document.getElementById('weight').value)
    })
    .then(res => {
        showNotif("✅ Container berhasil ditambahkan");

        load();

        document.getElementById('cid').value = '';
        document.getElementById('type').value = '';
        document.getElementById('weight').value = '';
    })
    .catch(err => {
        console.log(err.response);

        showNotif("❌ Gagal menambahkan data", "#d00000");

        const e = err.response.data;

        document.getElementById('err_id').innerText = e.container_id ?? '';
        document.getElementById('err_type').innerText = e.waste_type ?? '';
        document.getElementById('err_weight').innerText = e.weight_kg ?? '';
    });
}

function archive(id) {
    api.patch(`/containers/${id}/archive`)
    .then(() => {
        showNotif("📦 Container di-archive");
        load();
    });
}

function del(id) {
    if (confirm("Yakin hapus?")) {
        api.delete(`/containers/${id}`)
        .then(() => {
            showNotif("🗑️ Container dihapus", "#d00000");
            load();
        });
    }
}

function showNotif(msg, color = "#0077b6") {
    const notif = document.getElementById("notif");

    notif.innerText = msg;
    notif.style.background = color;
    notif.style.display = "block";

    setTimeout(() => {
        notif.style.display = "none";
    }, 2000);
}


load();