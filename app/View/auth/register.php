        <div class="page page-center">
            <div class="container container-tight py-4">
                <div class="text-center mb-4">
                  <div style="font-size:25px; font-weight:bold;"><span style="color:#4f7ccf;">RF</span>BloG</div>
                </div>
                <div class="card card-md">
                    <div class="card-body">
                        <h2 class="h2 text-center mb-4">
                            Buat Akun
                        </h2>
                        <form id="form" action="./" method="post" autocomplete="off" >
                            <div class="mb-3">
                                <div class="col-auto">
                                  <span class="avatar avatar-xl">
                                    <img id="preview" src="/assets/image/avatar/default.png" alt="avatar" width="100%" height="100%">
                                  </span>
                                </div>
                                <label class="form-label">Avatar</label>
                                <input id="avatar" type="file" class="form-control" autocomplete="off"/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input id="username" type="text" class="form-control" placeholder="nama mu" autocomplete="off" required/>
                            </div>
                            <div class="mb-2">
                                <label class="form-label"> Password <span class="form-label-description"> <a href="./forgot-password.html">Lupa password</a> </span> </label>
                                <div class="input-group input-group-flat">
                                    <input id="password" type="password" class="form-control" placeholder="Your password" autocomplete="off" required/>
                                    <span class="input-group-text">
                                        <a href="#" class="link-secondary" title="Show password" data-bs-toggle="tooltip"><!-- Download SVG icon from http://tabler-icons.io/i/eye -->
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="icon"
                                                width="24"
                                                height="24"
                                                viewBox="0 0 24 24"
                                                stroke-width="2"
                                                stroke="currentColor"
                                                fill="none"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path
                                                    stroke="none"
                                                    d="M0 0h24v24H0z"
                                                    fill="none"
                                                />
                                                <path
                                                    d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"
                                                />
                                                <path
                                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"
                                                />
                                            </svg>
                                        </a>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Confirm Password </label>
                                <div class="input-group input-group-flat">
                                    <input id="confirm-password" type="password" class="form-control" placeholder="Your password" autocomplete="off" required/>
                                </div>
                            </div>
                            <div class="form-footer">
                                <button type="submit" class="btn btn-primary w-100" > Register </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="text-center text-secondary mt-3">
                    Sudah punya akun?
                    <a href="/users/login" tabindex="-1">Masuk</a>
                </div>
            </div>
        </div>
        <!-- Libs JS -->
        <script src="/assets/js/tabler.min.js?1692870487" defer></script>
        <script src="/assets/alertify/alertify.min.js"></script>
        <script type="text/javascript" charset="utf-8">
            const submitBtn = document.getElementById("submit");
            let avatarInput = document.getElementById("avatar");
            let avatarPreview = document.getElementById("preview");
            
            alertify.set('notifier','position', 'top-center');
            
            avatarInput.onchange = evt => { 
              const [file] = avatarInput.files;
              if (file) { avatarPreview.src = URL.createObjectURL(file) }
            }
            
            
            function register() {
                // Ambil data dari input teks
                let avatarValue = document.getElementById("avatar");
                let nameValue = document.getElementById("username").value;
                let passwordValue = document.getElementById("password").value;
                let confirmPasswordValue = document.getElementById("confirm-password").value;

                // Buat objek FormData untuk mengirim data ke server
                let formData = new FormData();
                formData.append("avatar", avatarValue.files[0]);
                formData.append("name", nameValue);
                formData.append("password", passwordValue);
                formData.append("confirm_password", confirmPasswordValue);

                //alertP.innerHTML = `<span class="loader mx-auto"></span>`;

                // Kirim permintaan Ajax
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "http://localhost:8000/api/users/register", true);
                xhr.onreadystatechange = function () {
                    if ( xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
                        // Permintaan Ajax selesai, tanggapi respons dari server
                        let response = JSON.parse(xhr.responseText);
                        
                        if ( response.code == 201 ) {
                            console.log(response);
                            alertify.success('Silahkan Login');
                            alertify.success('Berhasil Register');
                            setTimeout(() => {
                              window.location.href = "/users/login";
                            }, 3000)
                            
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

            document.getElementById("form").addEventListener("submit", function (event) {
                event.preventDefault();
                register();
            });
        </script>
    </body>
</html>
