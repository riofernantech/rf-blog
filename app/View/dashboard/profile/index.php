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
                Profile
              </h2>
            </div>
            <!-- Page title actions -->

          </div>
        </div>
      </div>
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div class="card">
            <div class="row g-0">
              <div class="mx-auto col-12 col-md-9 d-flex flex-column">
                <div class="card-body">
                  <h2 class="mb-4">Akun Saya</h2>
                  <h3 class="card-title">Profile Details</h3>
                  <div class="row align-items-center">
                    <div class="col-auto">
                      <span class="avatar avatar-xl">
                          <img id="preview" src="/assets/image/avatar/<?= $model["user"]->getAvatar(); ?>" width="100%" height="100%">
                      </span>
                    </div>
                    <div class="col-auto">
                      <label for="input-avatar" class="btn">
                        Ubah avatar
                      </label>
                      <input id="input-avatar" class="d-none" type="file" name="avatar">
                    </div>
                  </div>
                  <h3 class="card-title mt-4">Nama</h3>
                  <p class="card-subtitle">Kamu bisa ubah nama kamu</p>
                  <div class="row g-3">
                    <div class="col-md-5">
                      <input id="username" type="text" class="form-control" value="<?= $model["user"]->getName(); ?>">
                    </div>

                    <h3 class="card-title mt-4">Password</h3>
                    <p class="card-subtitle">Jika kamu ingin ubah password, Kamu bisa dengan klik tombol ubah password
                      di bawah</p>
                    <div>
                      <a href="/dashboard/profile/editpassword" class="btn">
                        Ubah Password
                      </a>
                    </div>
                  </div>
                  <div class="card-footer bg-transparent mt-auto">
                    <div class="btn-list justify-content-end">
                      <a href="/dashboard" class="btn">
                        Batal
                      </a>
                      <a href="#" id="submit-save" class="btn btn-primary">
                        Simpan
                      </a>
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
    <script src="/assets/alertify/alertify.min.js"></script>

    <script type="text/javascript" charset="utf-8">
            let avatarInput = document.getElementById("input-avatar");
            let avatarPreview = document.getElementById("preview");
            
            alertify.set('notifier','position', 'top-center');
            
            avatarInput.onchange = evt => { 
              const [file] = avatarInput.files;
              if (file) { avatarPreview.src = URL.createObjectURL(file) }
            }
            
            
            function updateProfile() {
                // Ambil data dari input teks
                let avatarValue = document.getElementById("input-avatar");
                let nameValue = document.getElementById("username").value;

                // Buat objek FormData untuk mengirim data ke server
                let formData = new FormData();
                formData.append("avatar", avatarValue.files[0]);
                formData.append("name", nameValue);

                // Kirim permintaan Ajax
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "http://localhost:8000/api/user/update", true);
                xhr.onreadystatechange = function () {
                    if ( xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
                        // Permintaan Ajax selesai, tanggapi respons dari server
                        console.log(xhr.responseText);

                        let response = JSON.parse(xhr.responseText);
                        
                        if ( response.code == 200 ) {
                            console.log(response);
                            alertify.success('Berhasil Update');
                            setTimeout(() => {
                              window.location.reload();
                            }, 2000)
                        } else {
                            //console.log(response.data);
                            console.log('test');
                            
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
                updateProfile();
            });
            
          
        </script>

</body>

</html>