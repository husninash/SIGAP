document.addEventListener('DOMContentLoaded', function() {
    let currentStep = 1;
    let kadetData = null;
    let senjataData = null;

    const step1Div = document.getElementById('step1');
    const step2Div = document.getElementById('step2');
    const step3Div = document.getElementById('step3');
    const notificationDiv = document.getElementById('notification');
    const konfirmasiForm = document.getElementById('konfirmasiForm');

    function showNotification(message, isError = false) {
        notificationDiv.textContent = message;
        notificationDiv.className = 'notification-box show';
        if (isError) {
            notificationDiv.classList.add('error');
        }
        setTimeout(() => {
            notificationDiv.classList.remove('show');
            notificationDiv.classList.remove('error');
        }, 4000);
    }

    async function handleScan(uid) {
        if (currentStep === 1) {
            showNotification(`Memverifikasi UID Kadet: ${uid}...`);
            const response = await fetch(`api_handler.php?action=verifikasi_kadet&uid_rfid=${uid}`);
            const result = await response.json();

            if (result.status === 'success') {
                kadetData = result.data;
                document.getElementById('namaKadet').textContent = kadetData.nama;
                showNotification(`Verifikasi berhasil! Selamat datang, ${kadetData.nama}.`);
                step1Div.classList.remove('active');
                step2Div.classList.add('active');
                currentStep = 2;
            } else {
                showNotification(result.message, true);
            }
        } else if (currentStep === 2) {
            showNotification(`Memverifikasi UID Senjata: ${uid}...`);
            const response = await fetch(`api_handler.php?action=verifikasi_senjata&uid_rfid_senjata=${uid}`);
            const result = await response.json();

            if (result.status === 'success') {
                senjataData = result.data;
                document.getElementById('summaryNama').textContent = kadetData.nama;
                document.getElementById('summaryUidKadet').textContent = kadetData.uid;
                document.getElementById('summaryNomorSenjata').textContent = senjataData.nomor_senjata;
                document.getElementById('summaryUidSenjata').textContent = senjataData.uid;
                document.getElementById('hiddenUidKadet').value = kadetData.uid;
                document.getElementById('hiddenUidSenjata').value = senjataData.uid;
                
                showNotification(`Senjata ${senjataData.nomor_senjata} siap dipinjam.`);
                step2Div.classList.remove('active');
                step3Div.classList.add('active');
                currentStep = 3;
            } else {
                showNotification(result.message, true);
            }
        }
    }

    async function getLatestScan() {
        if (currentStep > 2) return;
        try {
            const response = await fetch('get_latest_scan.php');
            const data = await response.json();
            if (data.status === 'success' && data.uid !== '') {
                handleScan(data.uid);
            }
        } catch (error) {
            console.error('Gagal mengambil data scan:', error);
        }
    }

    konfirmasiForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(konfirmasiForm);
        const uidKadet = formData.get('uid_rfid_kadet');
        const uidSenjata = formData.get('uid_rfid_senjata');

        const response = await fetch(`api_handler.php?action=proses_peminjaman&uid_rfid_kadet=${uidKadet}&uid_rfid_senjata=${uidSenjata}`);
        const result = await response.json();
        
        if (result.status === 'success') {
            showNotification(result.message);
            setTimeout(() => { window.location.href = 'index.php'; }, 2000);
        } else {
            showNotification(result.message, true);
        }
    });

    setInterval(getLatestScan, 1500);
});
