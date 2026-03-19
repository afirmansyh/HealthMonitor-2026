@extends('layouts.page')

@section('title', 'Cek Kolesterol Lengkap')

@section('content')
<div class="container section-title" data-aos="fade-up" id="ceksehat">
  <h2 class="text-success">Cek Kolesterol Lengkap</h2>
  <p>Masukkan nilai kolesterol total, HDL, dan LDL kamu. Jika hanya ingin cek salah satu, isi bagian itu saja.</p>
</div>

<div class="container">
  <div class="row justify-content-center gy-4">
    <div class="col-md-6">
      <div class="card shadow p-4 bg-light">
        <h5 class="mb-3 text-center text-success"><b>KALKULATOR KOLESTEROL</b></h5>

        <form id="kolesterolForm" onsubmit="cekKolesterol(event)">
          <div class="mb-3">
            <label for="total" class="form-label fw-bold text-success">Kolesterol Total (mg/dL)</label>
            <input type="number" class="form-control" id="total" placeholder="Contoh: 190">
          </div>

          <div class="mb-3">
            <label for="hdl" class="form-label fw-bold text-success">Kolesterol HDL (mg/dL)</label>
            <input type="number" class="form-control" id="hdl" placeholder="Contoh: 55">
          </div>

          <div class="mb-3">
            <label for="ldl" class="form-label fw-bold text-success">Kolesterol LDL (mg/dL)</label>
            <input type="number" class="form-control" id="ldl" placeholder="Contoh: 130">
          </div>

          <div class="text-center">
            <button type="submit" class="btn btn-success w-100 fw-bold">Cek Kolesterol</button>
          </div>
        </form>

        <hr>

        <div id="hasil" class="mt-3 text-center" style="display:none;">
          <h5 class="fw-bold text-success">Hasil Pemeriksaan Kolesterol</h5>

          <div id="hasilTotal" style="display:none;">
            <p class="fs-5 mb-1"><b>Total:</b> <span id="nilaiTotal"></span> mg/dL</p>
            <p id="kategoriTotal" class="fw-semibold text-success mb-3"></p>
          </div>

          <div id="hasilHDL" style="display:none;">
            <p class="fs-5 mb-1"><b>HDL:</b> <span id="nilaiHDL"></span> mg/dL</p>
            <p id="kategoriHDL" class="fw-semibold text-success mb-3"></p>
          </div>

          <div id="hasilLDL" style="display:none;">
            <p class="fs-5 mb-1"><b>LDL:</b> <span id="nilaiLDL"></span> mg/dL</p>
            <p id="kategoriLDL" class="fw-semibold text-success mb-3"></p>
          </div>

          <hr>
          <p id="saran" class="text-dark fw-semibold"></p>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function cekKolesterol(event) {
    event.preventDefault();

    const total = parseFloat(document.getElementById('total').value);
    const hdl = parseFloat(document.getElementById('hdl').value);
    const ldl = parseFloat(document.getElementById('ldl').value);

    // Jika semua kosong
    if (isNaN(total) && isNaN(hdl) && isNaN(ldl)) {
      alert('Masukkan minimal satu nilai kolesterol untuk dicek!');
      return;
    }

    document.getElementById('hasil').style.display = 'block';
    let saran = '';

    // Reset tampilan
    document.getElementById('hasilTotal').style.display = 'none';
    document.getElementById('hasilHDL').style.display = 'none';
    document.getElementById('hasilLDL').style.display = 'none';

    // Kolesterol Total
    if (!isNaN(total)) {
      let kategoriTotal = '';
      if (total < 160) kategoriTotal = 'Kolesterol total rendah';
      else if (total <= 199) kategoriTotal = 'Kolesterol total normal';
      else if (total <= 239) kategoriTotal = 'Kolesterol total batas tinggi';
      else kategoriTotal = 'Kolesterol total tinggi (berisiko)';

      document.getElementById('hasilTotal').style.display = 'block';
      document.getElementById('nilaiTotal').textContent = total;
      document.getElementById('kategoriTotal').textContent = kategoriTotal;
    }

    // Kolesterol HDL
    if (!isNaN(hdl)) {
      let kategoriHDL = '';
      if (hdl < 40) kategoriHDL = 'HDL rendah (tidak baik) – risiko penyakit jantung meningkat.';
      else if (hdl <= 59) kategoriHDL = 'HDL normal – pertahankan gaya hidup sehat.';
      else kategoriHDL = 'HDL tinggi (baik) – membantu melindungi jantung.';

      document.getElementById('hasilHDL').style.display = 'block';
      document.getElementById('nilaiHDL').textContent = hdl;
      document.getElementById('kategoriHDL').textContent = kategoriHDL;
    }

    // Kolesterol LDL
    if (!isNaN(ldl)) {
      let kategoriLDL = '';
      if (ldl < 100) kategoriLDL = 'LDL optimal (baik).';
      else if (ldl <= 129) kategoriLDL = 'LDL mendekati optimal.';
      else if (ldl <= 159) kategoriLDL = 'LDL batas tinggi – perlu waspada.';
      else if (ldl <= 189) kategoriLDL = 'LDL tinggi – risiko jantung meningkat.';
      else kategoriLDL = 'LDL sangat tinggi – konsultasikan dengan dokter.';

      document.getElementById('hasilLDL').style.display = 'block';
      document.getElementById('nilaiLDL').textContent = ldl;
      document.getElementById('kategoriLDL').textContent = kategoriLDL;
    }

    // Saran umum berdasarkan kondisi terparah
    if (!isNaN(total) && total >= 240 || !isNaN(ldl) && ldl >= 160) {
      saran = '⚠️ Kolesterolmu tergolong tinggi. Kurangi makanan berlemak dan konsultasikan ke dokter.';
    } else if (!isNaN(hdl) && hdl < 40) {
      saran = '💡 Tingkatkan HDL dengan berolahraga dan konsumsi lemak sehat.';
    } else {
      saran = '✅ Kolesterolmu berada dalam batas normal. Pertahankan pola hidup sehat!';
    }

    document.getElementById('saran').textContent = saran;
  }
</script>
@endsection
