    
    <div class="page-wrapper">
      <!-- Page header -->
       <div class="mt-2 col-10 col-lg-7 col-md-7 mx-auto">
              <form id="form" action="/" method="get">
                <div class="input-icon">
                  <span class="input-icon-addon">
                    <!-- Download SVG icon from http://tabler-icons.io/i/search -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                      stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                      <path d="M21 21l-6 -6" />
                    </svg>
                  </span>
                  <input id="search-input" type="text" class="form-control" placeholder="Cari…">
                </div>
              </form>
      </div>
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <!-- Page pre-title -->
              <div class="page-pretitle">
                Overview
              </div>
              <?php if($model["category"] != null): ?>
                 <h2 class="page-title">
                   <?= $model["category"]; ?>
                 </h2>
              <?php elseif($model["search"] != null): ?>
                  <h2 class="page-title">
                    <?= $model["search"]; ?>
                  </h2>  
              <?php else: ?>
                  <h2 class="page-title">
                    Semua Post
                  </h2>
              <?php endif; ?> 
              
            </div>
            <!-- Page title actions -->

          </div>
        </div>
      </div>
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div id="container-post" class="row row-deck row-cards">
            
            <!-- v1 -->
            
          </div>
          <div class="page-load-status">
            <img src="/assets/loader/loader.svg" />
            <p class="infinite-scroll-last">End of content</p>
            <p class="infinite-scroll-error">No more pages to load</p>
          </div>
          <input id="category" type="hidden" value="<?= $model["category"]; ?>">
          <input id="search" type="hidden" value="<?= $model["search"]; ?>">
          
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
  
  <script src="/assets/js/infinite-scroll.pkgd.min.js"></script>
  <script type="text/javascript" charset="utf-8"> 
           
            let containerPost = document.getElementById("container-post");
            let category = document.getElementById("category").value;
            let search = document.getElementById("search").value;
            let loader = document.querySelector(".page-load-status");

            let currentPage = 1;
            let isFetching = false;

            async function fetchPosts(page) {
                
                loader.style.display = "block";
                
                try {
                    let url = `http://localhost:8000/api/page/${page}`;

                    if (category) {
                      url = `http://localhost:8000/api/category/${category}/page/${page}`;
                    }

                    if (search) {
                      url = `http://localhost:8000/api/search/${search}/page/${page}`;
                    } 

                    const response = await fetch(url);
                    
                    if (!response.ok) {
                        loader.style.display = "none";
                        console.log('Error fetching data:', response.statusText);
                        return [];
                      }
                      
                    let data = await response.json();
                    
                    if ( data.code == 301) {
                      loader.style.display = "none";
                      return [];
                    }
                    
                    return data.data.posts; // array posts

                } catch (error) {
                    loader.style.display = "none";
                    console.error('Error:', error);
                    return [];
                }
            }

            let card = document.createElement('div');

            function renderPosts(posts) {
                let content = generateCard(posts);
                card.innerHTML = content;
                containerPost.append( ...card.children );
            }

            function formatDate(date) {
              const options = { year: 'numeric', month: 'long', day: 'numeric' };
              return new Intl.DateTimeFormat('id-ID', options).format(new Date(date));
            }
   
            // make card html
            function generateCard(data) {
              let content = ``;
              data.forEach(function (data) {
                content += `<div class="mb-4 col-11 col-sm-5 col-md-5 col-lg-4 mx-auto">
                <div class="card card-sm h-100">
                <a href="/show/${data.id}/${data.slug}" class="d-block">
                  <img src="/assets/image/thumbnail/${data.thumbnail}" class="rounded-3 card-img-top">
                </a>
                <div class="card-body">
                  <span class="badge bg-blue-lt mb-1">
                    <svg style="height: 12px;" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                      viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                      stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M11 3l9 9a1.5 1.5 0 0 1 0 2l-6 6a1.5 1.5 0 0 1 -2 0l-9 -9v-4a4 4 0 0 1 4 -4h4" />
                      <circle cx="9" cy="9" r="2" />
                    </svg>
                    ${data.category_name}
                  </span>
                  <a href="/show/${data.id}/${data.slug}" class="text-decoration-none nav-link">
                    <h3 class="card-title font-weight-bold mb-0">
                      ${data.title}
                    </h3>
                  </a>
                </div>
                <div class="card-footer">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <div class="d-flex align-items-center gap-2 font-weight-bold g-5 ">
                        <img src="/assets/image/avatar/${data.user_avatar}" alt="" width="30px" class="rounded-5" />
                        <div>${data.user_name}</div>
                      </div>
                    </div>
                    <div>
                      <div class=" text-muted">
                        <div>${formatDate(data.created_at)}</div>
                      </div>
                    </div>
                    <!-- <div class="ml-auto">
                      <a href="#" class="text-muted">
                    
                      </a>
                    </div> -->
                    </div>
                  </div>
                </div>
              </div>`;
              });
              
              return content;
            }

            async function handleScroll() {
                if (isFetching) return;

                const { scrollTop, scrollHeight, clientHeight } = document.documentElement;
                const buffer = 50; // Buffer threshold (200px sebelum akhir halaman)

                if (scrollTop + clientHeight >= scrollHeight - buffer) {
                    isFetching = true;
                    const posts = await fetchPosts(currentPage);
                    loader.style.display = "none";
                    if (posts.length > 0) {
                        renderPosts(posts);
                        currentPage++;
                        isFetching = false;
                    } else {
                        console.log('No more data.');
                    }
                }
            }

            window.addEventListener('scroll', handleScroll);

            async function initInfiniteScroll() {
                const posts = await fetchPosts(currentPage);
                loader.style.display = "none";
                if (posts.length > 0) {
                    renderPosts(posts);
                    currentPage++;
                } else {
                    console.log('No data found on first page.');
                }
            }

            // start infinite scroll fist
            initInfiniteScroll();


            function searchPath() {
                let searchValue = document.getElementById("search-input").value;
                if(searchValue == ""){
                  return `/`;
                }
                return `/search/${searchValue}`;
            }
            
            document.getElementById("form").addEventListener("submit", function (event) {
              event.preventDefault();
              window.location.href = searchPath();
            });
          
  </script>


  <!-- Tabler Core -->
  <script src="/assets/js/tabler.min.js?1692870487" defer></script>
  <script src="/assets/js/demo.min.js?1692870487" defer></script>

</body>

</html>