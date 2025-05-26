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
                  <div class="col-auto ms-auto border bg-blue-lt">
                    <div class="btn-list p-4">
                      <a href="/dashboard/post/create" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                          stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                          <path d="M12 5l0 14" />
                          <path d="M5 12l14 0" />
                        </svg>
                        Buat Postingan
                      </a>

                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col-sm-6 col-lg-3">
              <div class="card" onclick="window.location.href = '<?= $baseUrl ?>/dashboard/post/page/1'">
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
              <div class="card" onclick="window.location.href = '<?= $baseUrl ?>/dashboard/comments/page/1'">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="subheader">Comments</div>
                  </div>
                  <div class="h1 mb-3"><?= $model["totalcomments"]; ?></div>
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
      <footer class="footer footer-transparent d-print-none">
        <div class="container-xl">
          <div class="row text-center align-items-center flex-row-reverse">
            <div class="col-lg-auto ms-lg-auto">
              <ul class="list-inline list-inline-dots mb-0">
                <li class="list-inline-item">
                  <a href="https://tabler.io/docs" target="_blank" class="link-secondary" rel="noopener">
                   <span style="height:25px;" class="social social-app-facebook"></span>
                  </a>
                </li>
                <li class="list-inline-item">
                  <a href="./license.html" class="link-secondary">
                   <span style="height:25px;" class="social social-app-instagram"></span>
                  </a>
                </li>
                <li class="list-inline-item">
                  <a href="https://github.com/tabler/tabler" target="_blank" class="link-secondary" rel="noopener">
                   <span style="height:25px;" class="social social-app-github"></span>
                  </a>
                </li>
                <!-- <li class="list-inline-item">
                  <a href="https://github.com/sponsors/codecalm" target="_blank" class="link-secondary" rel="noopener">
                    riofernando.my.id
                  </a>
                </li> -->
              </ul>
            </div>
            <div class="col-12 col-lg-auto mt-3 mt-lg-0">
              <ul class="list-inline list-inline-dots mb-0">
                <li class="list-inline-item">
                  Copyright &copy; 2023
                  <a href="." class="link-secondary">RFBlog</a>.
                  All rights reserved.
                </li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </div>
   
  <!-- Tabler Core -->
  <script src="/assets/js/tabler.min.js?1692870487" defer></script>
  <script src="/assets/js/demo.min.js?1692870487" defer></script>

</body>

</html>