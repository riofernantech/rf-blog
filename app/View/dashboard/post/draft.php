    <div class="page-wrapper">
      <!-- Page header -->
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <h2 class="page-title">
                Draft
              </h2>
              <div class="page-pretitle mt-2">
                Daftar post kamu yang tidak ter-posting / dipublikasi
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div class="row row-cards">

            <div class="col-12">
              <div class="card">
                <div class="pb-8 table-responsive">
                  <table class="table table-vcenter text-nowrap card-table">
                    <thead>
                      <tr>
                        <th>Thumbnail</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th class="w-1"></th>
                      </tr>
                    </thead>
                    <tbody>
                      
                    <?php foreach ($model["posts"] as $post) : ?>
                      <tr>
                        <td data-label="Thumbnail">
                          <div class="d-flex py-1 align-items-center">
                            <span class="avatar me-2" style="background-image: url(/assets/image/thumbnail/<?= $post["thumbnail"]; ?>)"></span>
                          </div>
                        </td>
                        <td data-label="Title">
                          <div class="font-weight-medium text-wrap" style="width: 200px;">
                            <?= $post["title"]; ?>
                          </div>
                        </td>
                        <td class="text-secondary" data-label="Role">
                          <?= $post["date"]; ?>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                              aria-expanded="false">
                              Pilihan
                            </button>
                            <ul class="dropdown-menu">
                              <li><button class="dropdown-item" onclick="updateStatus(<?= $post["id"]; ?>)">Posting</button></li>
                              <li><a class="dropdown-item" href="/dashboard/post/edit/<?= $post["id"]; ?>">Edit</a></li>
                              <li><button class="dropdown-item" onclick="deletePost(<?= $post["id"]; ?>)">Hapus</button></li>
                          </ul>
                          </div>
                        </td>
                      </tr> 
                    <?php endforeach; ?>
                    
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            
            <?php if (isset($model["error"])) : ?>
                <div class="mx-auto alert alert-danger" role="alert">
                    <?= $model["error"] ; ?>
                </div>
            <?php endif; ?>
            
             <div class="col-12">
                <div class="card">
                  <div class="card-body col-5 mx-auto">
                    <ul class="pagination">
                      <!-- if page > 1 -->
                      <?php if($model["page"] > 1): ?>
                        <li class="page-item">
                          <a class="page-link" href="/dashboard/postdraft/page/<?= $model["page"] - 1; ?> " tabindex="-1" aria-disabled="true"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="/dashboard/postdraft/page/<?= $model["page"] - 1; ?> "><?= $model["page"] - 1; ?></a></li>
                      <?php else: ?>
                        <li class="page-item disabled">
                          <a class="page-link" href="/dashboard/postdraft/page/<?= $model["page"] - 1; ?> " tabindex="-1" aria-disabled="true"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg></a>
                        </li>
                      <?php endif; ?>
                     
                      <li class="page-item active"><a class="page-link" href="/dashboard/postdraft/page/<?= $model["page"]; ?> "><?= $model["page"]; ?></a></li>
                     
                      <!-- if page < totalpages -->
                      <?php if($model["page"] < $model["totalpages"]): ?>
                        <li class="page-item"><a class="page-link" href="/dashboard/postdraft/page/<?= $model["page"] + 1; ?> "><?= $model["page"] + 1; ?></a></li>
                        <li class="page-item">
                          <a class="page-link" href="/dashboard/postdraft/page/<?= $model["page"] + 1; ?> "><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg></a>
                        </li>
                      <?php else: ?>
                        <li class="page-item disabled">
                          <a class="page-link" href="/dashboard/postdraft/page/<?= $model["page"] + 1; ?> "><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg></a>
                        </li>
                      <?php endif; ?>
                      
                    </ul>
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
  <!-- Libs JS -->
  <!-- Tabler Core -->
  <script src="/assets/js/tabler.min.js?1692870487" defer></script>
  <script src="/assets/js/demo.min.js?1692870487" defer></script>
  <script src="/assets/alertify/alertify.min.js"></script>

  <script type="text/javascript" charset="utf-8">
            
            alertify.set('notifier','position', 'top-center');
            
            function updateStatus(postId) {
                let toPublic = 1;
                // Buat objek FormData untuk mengirim data ke server
                let formData = new FormData();
                formData.append("id", postId);
                formData.append("status", toPublic);

                // Kirim permintaan Ajax
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "http://localhost:8000/api/post/updatestatus", true);
                xhr.onreadystatechange = function () {
                    if ( xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
                        // Permintaan Ajax selesai, tanggapi respons dari server
                        let response = JSON.parse(xhr.responseText);
                        
                        if ( response.code == 200 ) {
                            console.log(response);
                            alertify.success('Berhasil diPosting');
                            setTimeout(() => {
                              window.location.reload();
                            }, 1000)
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
           
            function deletePost(postId) {
                // Buat objek FormData untuk mengirim data ke server
                let formData = new FormData();
                formData.append("id", postId);

                // Kirim permintaan Ajax
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "http://localhost:8000/api/post/delete", true);
                xhr.onreadystatechange = function () {
                    if ( xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
                        // Permintaan Ajax selesai, tanggapi respons dari server
                        let response = JSON.parse(xhr.responseText);
                        
                        if ( response.code == 200 ) {
                            console.log(response);
                            alertify.success('Post diHapus');
                            setTimeout(() => {
                              window.location.reload();
                            }, 1000)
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
            
          
  </script>

</body>

</html>