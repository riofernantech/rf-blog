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
                  <a href="/dashboard/profile/edit" class="btn">Batal</a>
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
                xhr.open("POST", "http://localhost:8000/api/user/updatepassword", true);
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