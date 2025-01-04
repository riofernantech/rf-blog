  <div class="page-wrapper">
      <!-- Page header -->
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <!-- Page pre-title -->
              <div class="page-pretitle">
                Overview
              </div>
              <h2 class="page-title">
                Dashboard
              </h2>
            </div>
            <!-- Page title actions -->

          </div>
        </div>
      </div>
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div class="row row-deck row-cards">

            <!-- v1 -->
            <div class="col-sm-6 col-lg-3">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="subheader">Post</div>
                  </div>
                  <div class="h1 mb-3"><?= $model["totalposts"]; ?></div>
                  <div class="d-flex mb-2">
                    <div>Total Postingan</div>
                  </div>
                  <div class="progress progress-sm">
                    <div class="progress-bar bg-primary" style="width: 100%" role="progressbar" aria-valuenow="75"
                      aria-valuemin="0" aria-valuemax="100" aria-label="75% Complete">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="subheader">View</div>
                  </div>
                  <div class="h1 mb-3">120</div>
                  <div class="d-flex mb-2">
                    <div>Total Pengunjung</div>
                  </div>
                  <div class="progress progress-sm">
                    <div class="progress-bar bg-success" style="width: 100%" role="progressbar" aria-valuenow="75"
                      aria-valuemin="0" aria-valuemax="100" aria-label="75% Complete">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="subheader">Comments</div>
                  </div>
                  <div class="h1 mb-3">24</div>
                  <div class="d-flex mb-2">
                    <div>Total Komentar</div>
                  </div>
                  <div class="progress progress-sm">
                    <div class="progress-bar bg-danger" style="width: 100%" role="progressbar" aria-valuenow="75"
                      aria-valuemin="0" aria-valuemax="100" aria-label="75% Complete">
                    </div>
                  </div>
                </div>
              </div>
            </div>



          </div>
        </div>
      </div>
<!-- Remove the container if you want to extend the Footer to full width. -->
<div class="my-5 footer footer-transparent" style="">

  <div class="text-lg-start text-dark col-12">
    <!-- Grid container -->
    <div class="container p-4">
      <!--Grid row-->
      <div class="row mt-4">
        <!--Grid column-->
        <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
          <h5 class="text-uppercase">Tentang</h5>
          <p>Situs yang membahas tentang pengetahuan dunia website yang meliputi informasi umum, source code, programming, WordPress dan lain sebagainya yang bisa Anda nikmati secara gratis.</p>
        </div>
        <!--Grid column-->

        <!--Grid column-->
        <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
          <h5 class="text-uppercase">Connect</h5>

          <ul class="list-unstyled">
            <li>
              <a href="#!" class="text-white"><i class="fas fa-shipping-fast fa-fw fa-sm me-2"></i>Supply</a>
            </li>
            <li>
              <a href="#!" class="text-white"><i class="fas fa-backspace fa-fw fa-sm me-2"></i>Returns</a>
            </li>
            <li>
              <a href="#!" class="text-white"><i class="far fa-file-alt fa-fw fa-sm me-2"></i>Regulations</a>
            </li>
            <li>
              <a href="#!" class="text-white"><i class="far fa-file-alt fa-fw fa-sm me-2"></i>Privacy policy</a>
            </li>
          </ul>
        </div>
        <!--Grid column-->
      </div>
      <!--Grid row-->
    </div>
    <!-- Grid container -->

    <!-- Copyright -->
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2)">
      © 2024 Copyright:
      <a class="text-white" href="https://mdbootstrap.com/">RioFernando</a>
    </div>
    <!-- Copyright -->
  </div>

</div>
<!-- End of .container -->
    </div>
  </div>
  
  <!-- Tabler Core -->
  <script src="/assets/js/tabler.min.js?1692870487" defer></script>
  <script src="/assets/js/demo.min.js?1692870487" defer></script>

</body>

</html>