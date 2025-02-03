    <div class="page-wrapper mt-3">
      <!-- Page header -->
      <!-- Page body -->
      <div class="content">
        <div class="container-xl">
          <div class="row row-cards">
            <div class="col-lg-8 mx-auto">
              <div class="card mb-2">
                <div class="card-body">
                  <ol class="breadcrumb breadcrumb-arrows" aria-label="breadcrumbs">
                    <li class="breadcrumb-item">
                      <a href="/" class="link-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                          stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                          stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                          <polyline points="5 12 3 12 12 3 21 12 19 12" />
                          <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                          <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                        </svg>
                        Home
                      </a>
                    </li>
                    <li class="breadcrumb-item">
                      <a href="/category/<?= $model["post"]["category_name"]; ?>" class="link-secondary">
                        <?= $model["post"]["category_name"]; ?>
                      </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                      <?= $model["post"]["title"]; ?>
                    </li>
                  </ol>
                </div>
              </div>
              <div class="card mb-3">
                <div class="card-body">

                  <?php if ($model["post"]["updated_at"] != $model["post"]["created_at"]) : ?>

                    <span class="badge bg-pink-lt mb-1">
                      <svg style="height: 12px" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M11 3l9 9a1.5 1.5 0 0 1 0 2l-6 6a1.5 1.5 0 0 1 -2 0l-9 -9v-4a4 4 0 0 1 4 -4h4" />
                        <circle cx="9" cy="9" r="2" />
                      </svg>
                      <?= "diupdate " . date("d M Y", strtotime($model["post"]["updated_at"])); ?>
                    </span>

                  <?php endif; ?>


                  <h1 class="text-capitalize mb-2">
                    <?= $model["post"]["title"]; ?>
                  </h1>

                  <span class="badge bg-blue-lt mb-3">
                    <svg style="height: 12px" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                      viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                      stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M11 3l9 9a1.5 1.5 0 0 1 0 2l-6 6a1.5 1.5 0 0 1 -2 0l-9 -9v-4a4 4 0 0 1 4 -4h4" />
                      <circle cx="9" cy="9" r="2" />
                    </svg>
                    <?= $model["post"]["category_name"]; ?>
                  </span>

                  <span class="badge bg-blue-lt mb-3">
                    <svg style="height: 12px" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                      viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                      stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M11 3l9 9a1.5 1.5 0 0 1 0 2l-6 6a1.5 1.5 0 0 1 -2 0l-9 -9v-4a4 4 0 0 1 4 -4h4" />
                      <circle cx="9" cy="9" r="2" />
                    </svg>
                    <?php echo $model["totalComments"]; ?>
                    Komentar
                  </span>

                  <div class="post-meta d-flex">

                    <div class="post-meta-1 col-8 d-flex gap-2">
                      <a href="#" class="btn btn-sm border-0 gap-2">
                        <img src="/assets/image/avatar/<?= $model["post"]["user_avatar"]; ?>" alt="" width="40px" class="rounded-5" />
                      </a>
                      <div class="post-meta-1-2 d-flex flex-column" style="font-weight:bold;">
                        <span><?= $model["post"]["user_name"]; ?></span>
                        <div style="font-size:11px;">
                          <?= "Diterbitkan : " . date("d M Y", strtotime($model["post"]["created_at"])); ?>
                        </div>
                      </div> 
                    </div>

                    <div class="post-meta-2 col-4">

                    </div>

                  </div>

                  <hr class="my-3" />
                  <img src="/assets/image/thumbnail/<?= $model["post"]["thumbnail"]; ?>" class="img-fluid mb-2" />

                  <div class="markdown">
                    <?= $model["post"]["body"]; ?>
                  </div>
                </div>
                <div class="card-footer">
                  <button class="btn btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                      stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <circle cx="6" cy="12" r="3" />
                      <circle cx="18" cy="6" r="3" />
                      <circle cx="18" cy="18" r="3" />
                      <line x1="8.7" y1="10.7" x2="15.3" y2="7.3" />
                      <line x1="8.7" y1="13.3" x2="15.3" y2="16.7" />
                    </svg>
                    Share
                  </button>
                  <a href="#" class="btn btn-facebook btn-sm" aria-label="Button">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                      stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3" />
                    </svg>
                    Facebook
                  </a>
                  <a href="#" class="btn btn-instagram btn-sm" aria-label="Button">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                      stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path
                        d="M22 4.01c-1 .49 -1.98 .689 -3 .99c-1.121 -1.265 -2.783 -1.335 -4.38 -.737s-2.643 2.06 -2.62 3.737v1c-3.245 .083 -6.135 -1.395 -8 -4c0 0 -4.182 7.433 4 11c-1.872 1.247 -3.739 2.088 -6 2c3.308 1.803 6.913 2.423 10.034 1.517c3.58 -1.04 6.522 -3.723 7.651 -7.742a13.84 13.84 0 0 0 .497 -3.753c-.002 -.249 1.51 -2.772 1.818 -4.013z" />
                    </svg>
                    Instagram
                  </a>
                  <a href="#" class="btn btn-green btn-sm" aria-label="Button">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                      stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <rect x="3" y="5" width="18" height="14" rx="4" />
                      <path d="M10 9l5 3l-5 3z" />
                    </svg>
                    Whatsapp
                  </a>
                </div>
              </div>

              <h2 class="page-title">
                Komentar
              </h2>

              <div id="last-comment"></div>

              <div class="mt-3 mx-auto col-11 col-lg-8 col-xl-10 d-flex flex-column">
                <div class="card-body scrollable" style="height: 25rem">
                  <div class="chat">
                    <div class="chat-bubbles">
                      
                    <?php foreach ($model["comments"] as $comment) : ?>
                      <?php if( $model["user"] != null && $comment["user_id"] == $model["user"]->id ): ?>
                      <div class="chat-item">
                        <div class="row align-items-end justify-content-end">
                          <div class="col col-lg-6">
                            <div class="chat-bubble chat-bubble-me">
                              <div class="chat-bubble-title">
                                <div class="row">
                                  <div class="col chat-bubble-author"><?= $comment["user_name"]; ?></div>
                                  <div class="col-auto chat-bubble-date"><?= $comment["date"]; ?></div>
                                </div>
                              </div>
                              <div class="chat-bubble-body">
                                <p><?= $comment["body"]; ?></p>
                              </div>
                              <!-- delete comment -->
                              <div class="dropdown d-flex justify-content-end">
                                <a class="btn p-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                  <svg width="20px" height="20px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="#000000" class="bi bi-three-dots-vertical">
                                    <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                  </svg>
                                </a>
                                <ul class="dropdown-menu"><li><button class="dropdown-item" onclick="deleteComment(<?= $comment["id"] ?>)">Hapus</button></li></ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-auto"><span class="avatar" style="background-image: url(/assets/image/avatar/<?= $comment["user_avatar"]; ?>)"></span>
                          </div>
                        </div>
                      </div>
                      <?php else: ?>
                      <div class="chat-item">
                        <div class="row align-items-end">
                            <div class="col-auto"><span class="avatar" style="background-image: url(/assets/image/avatar/<?= $comment["user_avatar"]; ?>)"></span>
                            </div>
                            <div class="col col-lg-6">
                              <div class="chat-bubble">
                                <div class="chat-bubble-title">
                                  <div class="row">
                                    <div class="col chat-bubble-author"><?= $comment["user_name"]; ?></div>
                                    <div class="col-auto chat-bubble-date"><?= $comment["date"]; ?></div>
                                  </div>
                                </div>
                                <div class="chat-bubble-body">
                                  <p><?= $comment["body"]; ?></p>
                                </div>
                              </div>
                            </div>
                        </div>
                      </div>
                      <?php endif; ?>
                    <?php endforeach ; ?>
                    
                    <div id="last-comment"></div>
                       
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <div class="input-group input-group-flat">
                    <form id="form" action="/comment/add" method="post" class="mx-auto d-flex justify-content-between col-12 col-sm-9 col-md-9 col-lg-9 col-xl-9">
                        <input id="post-id" name="post_id" type="hidden" class="form-control" value="<?= $model["post"]["id"]; ?>" />
                        <input id="comment" name="body" type="text" class="form-control" autocomplete="off" placeholder="Ketik komen" required/>
                        <button type="submit" class="btn btn-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
                          Kirim
                        </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<!-- Remove the container if you want to extend the Footer to full width. -->
<div class="my-5" style="background-color:#262626;">

  <div class="text-lg-start text-white col-12">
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
 
  <!-- Tabler Core -->
  <!-- <script src="/assets/highlight/highlight.min.js"></script> -->
  <script src="/assets/js/prism.js" defer></script>
  <script src="/assets/js/tabler.min.js?1692870487" defer></script>
  <script src="/assets/js/demo.min.js?1692870487" defer></script>
  <script src="/assets/alertify/alertify.min.js"></script>

  <script>
            const submitBtn = document.getElementById("submit");
            const anchorComment = document.getElementById("last-comment");
            alertify.set('notifier','position', 'top-center');
            
            function addComment() {
                // Ambil data dari input teks
                let postIdValue = document.getElementById("post-id").value;
                let commentValue = document.getElementById("comment").value;

                // Buat objek FormData untuk mengirim data ke server
                let formData = new FormData();
                formData.append("post_id", postIdValue);
                formData.append("body", commentValue);

                // Kirim permintaan Ajax
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "http://localhost:8000/api/comment/add", true);
                xhr.onreadystatechange = function () {

                    if ( xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200 ) {
                        // Permintaan Ajax selesai, tanggapi respons dari server
                        try {
                          let response = JSON.parse(xhr.responseText);
                          if ( response["code"] == 200  ) {
                              alertify.success('Komen ditambahkan');  
                              setTimeout(() => {
                                location.reload();
                                scrollToCommentSection();
                              }, 500)
                          }             
                        } catch (error) {
                          alertify.error('login untuk komen');
                          setTimeout(() => {
                            window.location.href = "/users/login";
                          }, 500)
                        }
                        
                    } else {
                     // alertify.error('Error');
                    }
                };

                xhr.send(formData);
            }
            

            document.getElementById("form").addEventListener("submit", function (event) {
              event.preventDefault();
              addComment();
            });
            
            
            function deleteComment(commentId) {
                // Buat objek FormData untuk mengirim data ke server
                let formData = new FormData();
                formData.append("id", commentId);

                // Kirim permintaan Ajax
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "http://localhost:8000/api/comment/delete", true);
                xhr.onreadystatechange = function () {
                    if ( xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200 ) {
                        // Permintaan Ajax selesai, tanggapi respons dari server
                        let response = JSON.parse(xhr.responseText);
                        if ( response["code"] == 200  ) {
                            alertify.success('Komen dihapus');
                            setTimeout(() => {
                              location.reload();
                              scrollToCommentSection();
                            }, 500)
                            console.log(response);
                        } else {
                            alertify.error(response.data);
                            console.log(response);
                        }
                    } else {
                     // alertify.error('Error');
                    }
                };
                xhr.send(formData);
            }
            
            function scrollToCommentSection() {
              anchorComment.scrollIntoView();
            }
            
  </script>
</body>

</html>