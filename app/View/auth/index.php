        <div class="page page-center">
            <div class="container container-tight py-4">
                <div class="text-center mb-4">
                  <div style="font-size:25px; font-weight:bold;"><span style="color:#4f7ccf;">RF</span>BloG</div>
                </div>
                <div class="card card-md">
                    <div class="card-body">
                        <div class="row">
                          <div class="border-0 avatar avatar-xl mx-auto">
                            <img src="/assets/image/avatar/login.gif" width="100">
                          </div>
                        </div>
                        <h2 class="h2 text-center mb-4">
                            Login ke Akun
                        </h2>
                        <form id="form" action="./" method="post" autocomplete="off">
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input id="username" type="text" class="form-control" placeholder="nama mu" autocomplete="off" required />
                            </div>
                            <div class="mb-2">
                                <label class="form-label">
                                    Password
                                    <span class="form-label-description">
                                        <a href="./forgot-password.html"
                                            >Lupa password</a
                                        >
                                    </span>
                                </label>
                                <div class="input-group input-group-flat">
                                    <input
                                        id="password"
                                        type="password"
                                        class="form-control"
                                        placeholder="Password mu"
                                        required />
                                    <span class="input-group-text">
                                        <a
                                            href="#"
                                            class="link-secondary"
                                            title="Show password"
                                            data-bs-toggle="tooltip"
                                            ><!-- Download SVG icon from http://tabler-icons.io/i/eye -->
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
                            <div class="form-footer">
                                <button
                                    type="submit"
                                    class="btn btn-primary w-100"
                                >
                                    Sign in
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="text-center text-secondary mt-3">
                    Belum punya akun?
                    <a href="/users/register" tabindex="-1">Daftar</a>
                </div>
            </div>
        </div>
        <!-- Libs JS -->
        <script src="/assets/js/tabler.min.js?1692870487" defer></script>
        <script src="/assets/alertify/alertify.min.js"></script>
        <script type="text/javascript" charset="utf-8">
            const submitBtn = document.getElementById("submit");
            alertify.set('notifier','position', 'top-center');
            
            function login() {
               // alertException.style.display = "none";
                // Ambil data dari input teks
                let nameValue = document.getElementById("username").value;
                let passwordValue = document.getElementById("password").value;

                // Buat objek FormData untuk mengirim data ke server
                let formData = new FormData();
                formData.append("name", nameValue);
                formData.append("password", passwordValue);

                // Kirim permintaan Ajax
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "http://localhost:8000/api/users/login", true);
                xhr.onreadystatechange = function () {
                    if ( xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200 ) {
                        // Permintaan Ajax selesai, tanggapi respons dari server
                        let response = JSON.parse(xhr.responseText);
                        if ( response.code == 200 ) {
                            alertify.success('Berhasil Login');
                            console.log(response)
                            window.location.href = "/";
                        } else {
                            alertify.error(response.data);
                            console.log(response)
                        }
                    } else {
                        //alert("error");
                    }
                };
                xhr.send(formData);
            }

            document.getElementById("form").addEventListener("submit", function (event) {
                event.preventDefault();
                login();
            });
        </script>
    </body>
</html>
