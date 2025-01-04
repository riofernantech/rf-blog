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
            <div class="col-md-6 mx-auto">
              <form class="card" method="post" action="/api/user/editpassword">
                <div class="card-header">
                  <h3 class="card-title">Ubah Password</h3>
                </div>
                <div class="card-body">

                  <div class="mb-3">
                    <label class="form-label required">Password</label>
                    <div>
                      <input id="old-password" type="password" class="form-control" placeholder="Password kamu saat ini">

                    </div>
                  </div>
                  <div class="mb-3">
                    <label class="form-label required">Password Baru</label>
                    <div>
                      <input id="new-password" type="password" class="form-control" placeholder="Password baru kamu">
                      <small class="form-hint">
                        Buat password baru mu dengan kuat
                      </small>
                    </div>
                  </div>

                </div>
                <div class="card-footer text-end">
                  <button id="submit-save" type="submit" class="btn btn-primary">Simpan</button>
                </div>

              </form>
            </div>


          </div>
        </div>
      </div>
      <footer class="footer footer-transparent d-print-none">
        <div class="container-xl">
          <div class="row text-center align-items-center flex-row-reverse">
            <div class="col-lg-auto ms-lg-auto">
              <ul class="list-inline list-inline-dots mb-0">
                <li class="list-inline-item"><a href="https://tabler.io/docs" target="_blank" class="link-secondary"
                    rel="noopener">Documentation</a></li>
                <li class="list-inline-item"><a href="./license.html" class="link-secondary">License</a></li>
                <li class="list-inline-item"><a href="https://github.com/tabler/tabler" target="_blank"
                    class="link-secondary" rel="noopener">Source code</a></li>
                <li class="list-inline-item">
                  <a href="https://github.com/sponsors/codecalm" target="_blank" class="link-secondary" rel="noopener">
                    <!-- Download SVG icon from http://tabler-icons.io/i/heart -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-pink icon-filled icon-inline" width="24"
                      height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                      stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" />
                    </svg>
                    Sponsor
                  </a>
                </li>
              </ul>
            </div>
            <div class="col-12 col-lg-auto mt-3 mt-lg-0">
              <ul class="list-inline list-inline-dots mb-0">
                <li class="list-inline-item">
                  Copyright &copy; 2023
                  <a href="." class="link-secondary">Tabler</a>.
                  All rights reserved.
                </li>
                <li class="list-inline-item">
                  <a href="./changelog.html" class="link-secondary" rel="noopener">
                    v1.0.0-beta20
                  </a>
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
  <script src="/assets/alertify/alertify.min.js"></script>

  <script type="text/javascript" charset="utf-8">
            
            alertify.set('notifier','position', 'top-center');
            
            
            function updatePassword() {
                // Ambil data dari input teks
                let oldPasswordValue = document.getElementById("old-password").value;
                let newPasswordValue = document.getElementById("new-password").value;

                // Buat objek FormData untuk mengirim data ke server
                let formData = new FormData();
                formData.append("old_password", oldPasswordValue);
                formData.append("new_password", newPasswordValue);

                // Kirim permintaan Ajax
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "http://localhost:8000/api/user/editpassword", true);
                xhr.onreadystatechange = function () {
                    if ( xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
                        // Permintaan Ajax selesai, tanggapi respons dari server
                        let response = JSON.parse(xhr.responseText);
                        
                        if ( response.code == 200 ) {
                            console.log(response);
                            alertify.success('Berhasil Update Password');
                            setTimeout(() => {
                              window.location.reload();
                            }, 2000)
                        } else {
                            console.log(response);
                            alertify.error(response.data);
                        }
                        
                    } else {
                        //alert("error");
                    }
                };
                xhr.send(formData);
            }

            document.getElementById("submit-save").addEventListener("click", function (event) {
                event.preventDefault();
                updatePassword();
            });
            
          
  </script>

</body>

</html>