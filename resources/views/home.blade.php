<!DOCTYPE html>
<html>
<head>
    <title>Velunara</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }
        body { background:#000; }
        .container { max-width:420px; margin:auto; padding:15px; }
        .header { text-align:center; margin-bottom:15px; }
        .badge { background:black; color:white; padding:5px 12px; border-radius:20px; display:inline-block; }
        .card { background:white; border-radius:18px; overflow:hidden; margin-bottom:15px; box-shadow:0 8px 25px rgba(0,0,0,0.08); }
        .slider { position:relative; overflow:hidden; }
        .slides { display:flex; transition:0.4s ease; }
        .slides img { width:100%; flex:0 0 100%; height:260px; object-fit:cover; }
        .arrow { position:absolute; top:50%; transform:translateY(-50%); background:rgba(0,0,0,0.5); color:white; border:none; padding:8px 10px; border-radius:50%; cursor:pointer; z-index:2; }
        .left { left:10px; }
        .right { right:10px; }
        .dots { position:absolute; bottom:10px; width:100%; text-align:center; }
        .dot { width:7px; height:7px; background:#ccc; display:inline-block; margin:3px; border-radius:50%; cursor:pointer; }
        .dot.active { background:white; }
        .card-content { padding:15px; }
        .price { font-size:20px; font-weight:600; }
        .old-price { text-decoration:line-through; font-size:13px; color:#888; }
        .timer { color:red; font-size:13px; margin:10px 0; }
        .btn { width:100%; padding:14px; border:none; border-radius:12px; background:black; color:white; cursor:pointer; }
        .trust { font-size:12px; text-align:center; margin-top:8px; color:#666; }
        .testimoni { background:white; padding:12px; border-radius:12px; margin-top:12px; }
        .modal { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); display:none; justify-content:center; align-items:center; }
        .modal-box { background:white; padding:20px; border-radius:18px; width:90%; max-width:360px; position:relative; }
        .close-btn { position:absolute; top:10px; right:15px; border:none; background:none; font-size:20px; cursor:pointer; }
        input, textarea { width:100%; padding:10px; margin:6px 0; border-radius:10px; border:1px solid #ddd; }
        #errorMsg, #errorBayar { color:red; font-size:12px; display:none; }
        .loading, .success { display:none; margin-top:10px; font-size:13px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="badge">
            <img src="/images/mylogo.png" style="height:50px;">
        </div>
        <h2 style="color:#ddd">VELUNARA WEBSTORE</h2>
    </div>

    <!-- PRODUK 1 -->
    <div class="card">
        <div class="slider" data-slider-id="0">
            <div class="slides">
                <img src="/images/sepatu1.png">
                <img src="/images/sepatu2.png">
                <img src="/images/sepatu3.png">
            </div>
            <button class="arrow left" onclick="prevSlide(0)">‹</button>
            <button class="arrow right" onclick="nextSlide(0)">›</button>
            <div class="dots"></div>
        </div>
        <div class="card-content">
            <h2>Sepatu Sneakers Pria</h2>
            <div class="price">Rp 49.000</div>
            <div class="old-price">Rp 99.000</div>
            <div class="timer">⏰ Promo: <span class="countdown">05:00</span></div>
            <button class="btn" onclick="openModal('Sepatu Sneakers Pria',49000)">BELI SEKARANG</button>
            <div class="trust">✔ Dikirim hari ini | ✔ Banyak pembeli</div>
        </div>
    </div>

    <!-- PRODUK 2 -->
    <div class="card">
        <div class="slider" data-slider-id="1">
            <div class="slides">
                <img src="/images/sepatu3.png">
                <img src="/images/sepatu2.png">
                <img src="/images/sepatu1.png">
            </div>
            <button class="arrow left" onclick="prevSlide(1)">‹</button>
            <button class="arrow right" onclick="nextSlide(1)">›</button>
            <div class="dots"></div>
        </div>
        <div class="card-content">
            <h2>Sepatu Casual Premium</h2>
            <div class="price">Rp 59.000</div>
            <div class="old-price">Rp 120.000</div>
            <div class="timer">⏰ Promo: <span class="countdown">05:00</span></div>
            <button class="btn" onclick="openModal('Sepatu Casual Premium',59000)">BELI SEKARANG</button>
            <div class="trust">✔ Dikirim hari ini | ✔ Banyak pembeli</div>
        </div>
    </div>

</div>

<!-- MODAL -->
<div class="modal" id="modal">
    <div class="modal-box">
        <button class="close-btn" onclick="closeModal()">✕</button>

        <!-- STEP 1 -->
        <div id="step1">
            <h3 id="productName">Produk</h3>
            <input type="text" id="nama" placeholder="Nama">
            <textarea id="alamat" placeholder="Alamat"></textarea>
            <input type="text" id="hp" placeholder="No HP">
            <div id="errorMsg"></div>
            <button class="btn" onclick="nextStep()">LANJUT</button>
        </div>

        <!-- STEP 2 -->
        <div id="step2" style="display:none;">
            <h3>Pembayaran</h3>
            <p>Total Bayar:</p>
            <h2 id="totalHarga">Rp 0</h2>
            <img src="/images/qris.png" style="width:100%; border-radius:12px; margin:10px 0;">
            <button class="btn" onclick="showUpload()">Saya Sudah Bayar</button>

            <div id="uploadSection" style="display:none;">
                <input type="file" id="bukti" accept="image/*">
                <div id="errorBayar"></div>
                <button class="btn" onclick="kirimBukti()">Kirim Bukti</button>
            </div>

            <div class="loading" id="loading">⏳ Mengirim data...</div>
            <div class="success" id="success">✅ Data berhasil dikirim</div>
        </div>
    </div>
</div>

<script>
let produkDipilih = "";
let hargaDipilih = 0;

// Modal
function openModal(namaProduk, harga) {
    produkDipilih = namaProduk;
    hargaDipilih = harga;
    document.getElementById('productName').innerText = namaProduk;
    document.getElementById('modal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('modal').style.display = 'none';
    document.getElementById('step1').style.display = 'block';
    document.getElementById('step2').style.display = 'none';
    document.getElementById('uploadSection').style.display = 'none';
    document.getElementById('loading').style.display = 'none';
    document.getElementById('success').style.display = 'none';
}

// Validasi Data
function nextStep() {
    let nama = document.getElementById('nama').value.trim();
    let alamat = document.getElementById('alamat').value.trim();
    let hp = document.getElementById('hp').value.trim();
    let error = document.getElementById('errorMsg');
    error.style.display = "none";

    if (!nama || !alamat || !hp) {
        error.innerText = "⚠️ Semua data wajib diisi!";
        error.style.display = "block";
        return;
    }
    if (!/^[0-9]{10,15}$/.test(hp)) {
        error.innerText = "⚠️ Nomor HP tidak valid!";
        error.style.display = "block";
        return;
    }

    document.getElementById('step1').style.display = 'none';
    document.getElementById('step2').style.display = 'block';
    document.getElementById('totalHarga').innerText = "Rp " + hargaDipilih.toLocaleString();
}

function showUpload() { document.getElementById('uploadSection').style.display = 'block'; }

function kirimBukti() {
    let bukti = document.getElementById('bukti').files[0];
    let error = document.getElementById('errorBayar');
    error.style.display = "none";

    if (!bukti) {
        error.innerText = "⚠️ Silakan upload bukti pembayaran!";
        error.style.display = "block";
        return;
    }

    document.getElementById('loading').style.display = 'block';

    let reader = new FileReader();
    reader.onload = function(e) {
        window.buktiBase64 = e.target.result;
        document.getElementById('loading').style.display = 'none';
        document.getElementById('success').style.display = 'block';
        setTimeout(lanjutWA, 2000);
    };
    reader.readAsDataURL(bukti);
}

function lanjutWA() {
    let nama = document.getElementById('nama').value;
    let alamat = document.getElementById('alamat').value;
    let hp = document.getElementById('hp').value;

    let pesan = `Halo admin Velunara,
Saya sudah bayar via QRIS.

Produk: ${produkDipilih}
Harga: Rp ${hargaDipilih}

Nama: ${nama}
Alamat: ${alamat}
No HP: ${hp}

Bukti pembayaran (Base64):
${window.buktiBase64 || ''}`;

    window.location.href = `https://wa.me/0895322032131?text=${encodeURIComponent(pesan)}`;
}

// klik luar modal
window.onclick = function(e) {
    if (e.target === document.getElementById('modal')) closeModal();
}

// TIMER
document.querySelectorAll('.countdown').forEach(el=>{
    let time = 300;
    setInterval(()=>{
        if(time>0){time--;
            let m = String(Math.floor(time/60)).padStart(2,'0');
            let s = String(time%60).padStart(2,'0');
            el.innerText = `${m}:${s}`;
        }
    },1000);
});

// SLIDER MULTI CARD
const sliders = document.querySelectorAll('.slider');
let sliderState = [];
sliders.forEach((slider,index)=>{
    const slides = slider.querySelector('.slides');
    const dotsContainer = slider.querySelector('.dots');
    sliderState[index] = 0;
    for(let i=0;i<slides.children.length;i++){
        const dot = document.createElement('span');
        dot.classList.add('dot');
        dot.onclick = ()=>{goToSlide(index,i);}
        dotsContainer.appendChild(dot);
    }
    updateSlider(index);
});

function updateSlider(i){
    const slider = sliders[i];
    const slides = slider.querySelector('.slides');
    slides.style.transform = `translateX(-${sliderState[i]*100}%)`;
    slider.querySelectorAll('.dot').forEach((d,idx)=>d.classList.toggle('active',idx===sliderState[i]));
}
function nextSlide(i){ sliderState[i]=(sliderState[i]+1)%sliders[i].querySelectorAll('.slides img').length; updateSlider(i);}
function prevSlide(i){ sliderState[i]=(sliderState[i]-1+sliders[i].querySelectorAll('.slides img').length)%sliders[i].querySelectorAll('.slides img').length; updateSlider(i);}
function goToSlide(sliderIdx, slideIdx){ sliderState[sliderIdx]=slideIdx; updateSlider(sliderIdx);}
</script>

</body>
</html>