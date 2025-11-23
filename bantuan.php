<?php 
$page_title = 'Bantuan & Dukungan'; //  judul halaman loh ya
require 'templates/header.php'; // Panggil header ini wak
?>

<div class="container mt-5 py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="text-success fw-bold display-4">BUTUH BANTUAN?</h1>
            <p class="fs-4 text-light mt-4">
                Hubungi service center kami jika Anda mengalami kendala dalam pendaftaran atau memiliki pertanyaan seputar event.
            </p>
            
            <hr class="border-success my-5">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card bg-dark border-secondary text-white h-100">
                        <div class="card-body p-4">
                            <i class="bi bi-envelope-fill text-success fs-1"></i>
                            <h4 class="card-title mt-3">Email</h4>
                            <p class="fs-5">Kirimkan pertanyaan Anda ke:</p>
                            <a href="mailto:support@padelin.id" class="h4 text-success text-decoration-none">support@padelin.id</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card bg-dark border-secondary text-white h-100">
                        <div class="card-body p-4">
                            <i class="bi bi-telephone-fill text-success fs-1"></i>
                            <h4 class="card-title mt-3">Telepon / WhatsApp</h4>
                            <p class="fs-5">Hubungi kami di jam kerja:</p>
                            <a href="tel:+628123456789" class="h4 text-success text-decoration-none">0812-3456-789</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
require 'templates/footer.php'; 
?>