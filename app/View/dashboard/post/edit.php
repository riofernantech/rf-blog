    <div class="page-wrapper">
      <!-- Page header -->
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <h2 class="page-title">
                Edit Postingan
              </h2>
            </div>
          </div>
        </div>
      </div>
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div class="row row-cards">

            <div class="col-md-6 order-md-first">
              <div class="card">
                <div class="card-body">
                  <img id="thumbnail-preview" src="/assets/image/thumbnail/<?= $model["post"]->thumbnail; ?>" class="object-fit-contain border rounded mb-2" width="250" height="150">
                  <div class="mb-3">
                    <div class="form-label">Thumbnail</div>
                    <div class="markdown text-secondary">Kamu bisa menambakan Thumbnail, jika tidak maka thumbnail akan
                      menjadi default
                    </div>
                    <input id="thumbnail" type="file" class="form-control" style="width: 60%;" />
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 order-first">
              <div class="card">
                <div class="card-body">
                  <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input id="title-post" type="text" class="form-control" placeholder="Judul postingan" value="<?= $model["post"]->title; ?>" required>
                    <input id="post-status" type="hidden" name="status" value="<?= $model["post"]->status; ?>">
                    <input id="post-id" type="hidden" name="id" value="<?= $model["post"]->id; ?>">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Pilih Kategori</label>
                    <select type="text" class="form-select category_id" id="select-users" value="">
                      <?php foreach($model["categories"] as $category): ?>
                        <?php if($category["id"] == $model["post"]->category_id): ?>
                          <option selected value="<?= $category["id"]; ?>"> <?= $category["name"]; ?> </option>
                        <?php else: ?>
                          <option value="<?= $category["id"]; ?>"> <?= $category["name"]; ?> </option>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Tag</label>
                    <div class="markdown text-secondary">(opsional), kosongkan jika tidak ingin memberi tag</div>
                    <div class="mt-3 col-6">
                      <?php $tags = $model["post"]->tags; ?>
                      <?php for ($i=0; $i < 3; $i++) : ?>

                        <?php if (isset($tags[$i])): ?>
                            <?php $value = $tags[$i]; ?>
                        <?php else: ?>
                            <?php $value = ""; ?>
                        <?php endif; ?>

                        <input type="text" class="form-control tag-post" placeholder="..." value="<?= $value; ?>">
                      <?php endfor; ?>

                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <form method="post">
                      <textarea id="tinymce-mytextarea"><?= $model["post"]->body; ?></textarea>
                    </form>
                  </div>
                </div>
              </div>
            </div>
            
            <span class="mt-2" id="loader"></span>

            <div class="mt-5 d-flex col-11 justify-content-end gap-3 mx-auto">
              <a href="/dashboard" class="btn btn-primary">Batal</a>
              <button id="submit-save" type="submit" class="btn btn-success">Simpan</button>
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
  <script src="/assets/alertify/alertify.min.js"></script>
  <script src="/assets/tinymce/tinymce.min.js" type="text/javascript" charset="utf-8"></script>
  <script src="/assets/js/tinymce.init.js"></script>
  <script src="/assets/js/tabler.min.js?1692870487" defer></script>
  <script src="/assets/js/demo.min.js?1692870487" defer></script>
  <script src="/assets/js/tom-select.base.min.js" defer></script>

  <script>
    // @formatter:off
    document.addEventListener("DOMContentLoaded", function () {
      var el;
      window.TomSelect && (new TomSelect(el = document.getElementById('select-users'), {
        copyClassesToDropdown: false,
        dropdownParent: 'body',
        controlInput: '<input>',
        render: {
          item: function (data, escape) {
            if (data.customProperties) {
              return '<div><span class="dropdown-item-indicator">' + data.customProperties + '</span>' + escape(data.text) + '</div>';
            }
            return '<div>' + escape(data.text) + '</div>';
          },
          option: function (data, escape) {
            if (data.customProperties) {
              return '<div><span class="dropdown-item-indicator">' + data.customProperties + '</span>' + escape(data.text) + '</div>';
            }
            return '<div>' + escape(data.text) + '</div>';
          },
        },
      }));
    });
    // @formatter:on
  </script>
  <script>
    document.getElementById("loader").style.display = "none";
    let thumbInput = document.getElementById("thumbnail");
    let thumbPreview = document.getElementById("thumbnail-preview");
   
   
    thumbInput.onchange = evt => { 
      const [file] = thumbInput.files;
      if (file) { thumbPreview.src = URL.createObjectURL(file) }
    }
    
    document.getElementById("submit-save").addEventListener("click", () => { 
      updatePost();
    });
    
    async function updatePost() {
        document.getElementById("loader").style.display = "inline-block";
        tinymce.activeEditor.uploadImages();
        alertify.set('notifier','position', 'top-center');
       
        // Ambil data dari input
        let idValue = document.getElementById("post-id").value;
        let titleValue = document.getElementById("title-post").value;
        let statusValue = document.getElementById("post-status").value;
        let thumbnailValue = document.getElementById("thumbnail");
        let categoryValue = document.querySelector(".category_id").value;
        let tagsValue = handleTags();
        if (!tagsValue) {
          loader.style.display = "none";
          return;
        }
        
        // Ambil konten dari TinyMCE secara async
        let bodyContent = await new Promise(resolve => {
          resolve(tinymce.activeEditor.getContent());
        });

        // Buat objek FormData untuk mengirim data ke server
        let formData = new FormData();
        formData.append("id", idValue);
        formData.append("title", titleValue);
        formData.append("body", bodyContent);
        formData.append("status", statusValue);
        formData.append("thumbnail", thumbnailValue.files[0]);
        formData.append("category_id", categoryValue);
        formData.append("tags", JSON.stringify(tagsValue));

        // Kirim permintaan Ajax
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "http://localhost:8000/api/post/update", true);
        xhr.onreadystatechange = function () {
            if ( xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200 ) {
                // Permintaan Ajax selesai, tanggapi respons dari server
                let response = JSON.parse(xhr.responseText);
                if ( response.code == 200  ) {
                  document.getElementById("loader").style.display = "none";
                  alertify.success('Post diupdate');  
                  console.log(response);
                  setTimeout(() => {
                    window.location.reload();
                  }, 1000)
                } else {
                  document.getElementById("loader").style.display = "none";
                  alertify.error(response.data);
                  console.log(response);
                }
            } else {
              // alertify.error('Error');
            }
        };
        xhr.send(formData);
    }

    function handleTags(){
      let tagsInput = document.querySelectorAll(".tag-post");
      let tmpValue = [];
      let result = [];

      tagsInput.forEach(tag => {
        tmpValue.push(tag.value.trim());
      });

      try {
        tmpValue.forEach(value => {
          if (value !== "") {
            if (value.length > 10) {
                throw new Error("Tag tidak boleh lebih dari 10 karakter!");
            }
            if (result.indexOf(value) !== -1) {
                throw new Error("Tag tidak boleh duplikat!");  
            }
            if (isNumeric(value)) {
                throw new Error("Tag tidak boleh hanya berisi angka");
            }
            
            result.push(value);
          }
        });

        return result;
        
      } catch (error) {
        alertify.error(error.message);
        return false;
      }
      
    }

    function isNumeric(value) { return /^-?\d+$/.test(value); }
  

  </script>
  

</body>

</html>