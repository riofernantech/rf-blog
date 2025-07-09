    <div class="page-wrapper mt-3">
      <!-- Page header -->
      <!-- Page body -->
      <div class="content">
        <div class="container-xl">
          <div class="row row-cards">
            <div class="col-lg-8 col-md-9 mx-auto">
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

                  <?php if ($model["post"]["is_published"] == 0) : ?>
                    <div class="d-flex justify-content-end mb-3">
                      <div>
                        <label class="form-label">
                          Private
                          <span
                            class="form-help"
                            data-bs-toggle="popover"
                            data-bs-placement="top"
                            data-bs-html="true"
                            data-bs-content="<p>Postingan ini tidak dipublikasi, hanya kamu yang dapat melihat</p>"
                            >?</span
                          >
                        </label>
                      </div>
                    </div>
                  <?php endif; ?>


                  <?php if ($model["post"]["updated_at"] != $model["post"]["created_at"]) : ?>

                    <span class="badge bg-pink-lt mb-1">
                      <svg style="height: 12px" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M11 3l9 9a1.5 1.5 0 0 1 0 2l-6 6a1.5 1.5 0 0 1 -2 0l-9 -9v-4a4 4 0 0 1 4 -4h4" />
                        <circle cx="9" cy="9" r="2" />
                      </svg>
                      <?= "Diupdate " . date("d M Y", strtotime($model["post"]["updated_at"])); ?>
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

                  <?php $tags = json_decode($model["post"]["tags"]) ; ?>
                  <?php foreach ($tags as $tag) : ?>
                  
                    <span class="badge bg-green-lt mb-3">
                      <svg style="height: 12px" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M11 3l9 9a1.5 1.5 0 0 1 0 2l-6 6a1.5 1.5 0 0 1 -2 0l-9 -9v-4a4 4 0 0 1 4 -4h4" />
                        <circle cx="9" cy="9" r="2" />
                      </svg>
                      <?= $tag; ?>
                    </span>

                  <?php endforeach; ?>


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

                    <?php if ($model["post"]["is_published"] == 1) : ?>
                      <div class="post-meta-2 col-4 d-flex justify-content-end">
                        <button style="font-size:13px;" type="button" class="my-auto btn bg-dark text-white px-2 py-1 rounded-5 d-flex gap-1" data-bs-toggle="modal" data-bs-target="#myModel" id="shareBtn" data-bs-placement="top" title="Click Me!" >
                          <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="Communication / Share_iOS_Export">
                            <path id="Vector" d="M9 6L12 3M12 3L15 6M12 3V13M7.00023 10C6.06835 10 5.60241 10 5.23486 10.1522C4.74481 10.3552 4.35523 10.7448 4.15224 11.2349C4 11.6024 4 12.0681 4 13V17.8C4 18.9201 4 19.4798 4.21799 19.9076C4.40973 20.2839 4.71547 20.5905 5.0918 20.7822C5.5192 21 6.07899 21 7.19691 21H16.8036C17.9215 21 18.4805 21 18.9079 20.7822C19.2842 20.5905 19.5905 20.2839 19.7822 19.9076C20 19.4802 20 18.921 20 17.8031V13C20 12.0681 19.9999 11.6024 19.8477 11.2349C19.6447 10.7448 19.2554 10.3552 18.7654 10.1522C18.3978 10 17.9319 10 17 10" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                          </svg> Bagikan
                        </button>
                      </div>
                    <?php endif; ?>

                  </div>

                  <hr class="my-3" />
                  <img style="width:100%;" src="/assets/image/thumbnail/<?= $model["post"]["thumbnail"]; ?>" class="img-fluid mb-2 rounded-4" />

                  <div class="markdown">
                    <?= $model["post"]["body"]; ?>
                  </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="myModel" tabindex="-1" aria-labelledby="myModelLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myModelLabel">Bagikan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p>Bagikan tautan melalui</p>
                                <div class="d-flex align-items-center icons">                
                                    <a href="#" class="fs-5 d-flex align-items-center justify-content-center">
                                        <span class="fab fa-facebook-f"></span>
                                    </a>                
                                    <a href="#" class="fs-5 d-flex align-items-center justify-content-center">
                                        <span class="fab fa-twitter"></span>
                                    </a>                
                                    <a href="#" class="fs-5 d-flex align-items-center justify-content-center">
                                        <span class="fab fa-instagram"></span>
                                    </a>                
                                    <a href="#" class="fs-5 d-flex align-items-center justify-content-center">
                                        <span class="fab fa-whatsapp"></span>
                                    </a>                
                                    <a href="#" class="fs-5 d-flex align-items-center justify-content-center">
                                        <span class="fab fa-telegram-plane"></span>
                                    </a>
                                </div>
                                <p>Atau salin tautan</p>
                                <div class="share-field field d-flex align-items-center justify-content-between">
                                    <span class="fas fa-link text-center"></span>
                                    <input id="share-input" type="text" value="some.com/share">
                                    <button>Salin</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    

                <div class="card-footer d-flex gap-2">
                  <h2 class="page-title">
                    <?php echo $model["totalComments"]; ?>
                  </h2>
                  <h2 class="page-title">
                    Komentar
                  </h2>
                </div>
              </div>


              <div id="last-comment"></div>

              <div class="mt-3 mx-auto col-11 col-lg-8 col-xl-10 d-flex flex-column">
                <div class="card-body scrollable" style="height: 25rem">
                  <div class="chat">
                    <div class="chat-bubbles">
                      
                    <?php foreach ($model["comments"] as $comment) : ?>
                      <?php if( $model["user"] != null && $comment["user_id"] == $model["user"]->getId() ): ?>
                      <div class="chat-item">
                        <div class="row align-items-end justify-content-end">
                          <div class="col col-lg-6">
                            <div class="chat-bubble chat-bubble-me">
                              <div class="chat-bubble-title">
                                <div class="row d-flex">
                                  <div class="col-6 chat-bubble-author"><?= $comment["user_name"]; ?></div>
                                  <!-- delete comment -->
                                  <div class="col-6 dropdown d-flex justify-content-end">
                                    <a class="btn p-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                      <svg width="20px" height="20px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="#000000" class="bi bi-three-dots-vertical">
                                        <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                      </svg>
                                    </a>
                                    <ul class="dropdown-menu"><li><button class="dropdown-item" onclick="deleteComment(<?= $comment["id"] ?>)">Hapus</button></li></ul>
                                  </div>
                                </div>
                                <div style="font-size:12px;" class="col-auto chat-bubble-date"><?= date("d M Y", strtotime($comment["date"])); ?></div>
                              </div>
                              <div class="chat-bubble-body">
                                <p><?= $comment["body"]; ?></p>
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
                                  </div>
                                  <div style="font-size:12px;" class="col-auto chat-bubble-date"><?= date("d M Y", strtotime($comment["date"])); ?></div>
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
                          } else {
                            alertify.error(response["data"]);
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

  <script>
    document.addEventListener('DOMContentLoaded',function(e){
            let field = document.querySelector('.share-field');
            let input = document.getElementById('share-input');
            let copyBtn = document.querySelector('.share-field button');

            copyBtn.onclick = () =>{
                input.select();
                if(document.execCommand("copy")){
                    field.classList.add('active');
                    copyBtn.innerText = 'Disalin';
                    setTimeout(()=>{
                        field.classList.remove('active');
                        copyBtn.innerText = 'Salin';
                    },3500)
                }
            }
        })
  </script>

</body>

</html>