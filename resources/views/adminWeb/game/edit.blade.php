@extends('adminWeb.base')
@section('content')
    <style>
        .swal-dark-popup {
            background-color: #1f1f26;
            color: #ffffff;
            padding: 30px 25px;
            border-radius: 10px;
        }
    </style>

    <section>
        <div class="d-flex align-items-center mb-4">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('games.index') }}" class=" text-decoration-none">
                    <h2 class="m-0 text-secondary fw-normal">Game List</h2>
                </a>
                <span class="text-muted">/</span>
                <h2 class="m-0 fw-bold">Edit Game</h2>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="w-100">
            <form method="POST" action="{{ route('games.update', $game->id) }}" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="p-5 w-100 border rounded-3 mb-5" style="background-color: #1f1f26;"> <!-- card dark -->
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <!-- Title -->
                            <div class="mb-3">
                                <label for="gameTitle" class="form-label text-secondary">Game Title</label>
                                <input type="text" class="form-control h-25 text-light bg-dark border-secondary"
                                    id="gameTitle" name="ttlGame" placeholder="Enter game title..."
                                    value="{{ $game->ttlGame }}">
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="gameDesc" class="form-label text-secondary">Game Description</label>
                                <textarea class="form-control h-25 text-light bg-dark border-secondary" id="gameDesc" name="gameDesc" rows="10"
                                    placeholder="Enter game description...">{{ $game->desc }}</textarea>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="desc" class="form-label text-secondary">Game Thumbnail</label>
                            <div class="position-relative border rounded-1 overflow-hidden"
                                style="height: 250px; background-color:#1f1b1b;">
                                <!-- overlay background -->
                                <div class="position-absolute h-100 w-100 z-0" id="thumbnailPrev">
                                </div>

                                <!-- button -->
                                <div class="position-absolute top-50 start-50 translate-middle z-10">
                                    <label for="btnAddThumbnail" class="btn btn-outline-light p-3">
                                        + Add Thumbnail
                                    </label>
                                    <input type="file" id="btnAddThumbnail" class="d-none" class="thumbnail"
                                        name="gameThmbnl" value="{{ $game->thumbnail }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <!-- Start Time -->
                        <div class="mb-3 col-12 col-md-6">
                            <label for="start_time" class="form-label text-secondary">Start Time :
                                {{ $game->startTime }}</label>
                            <input type="datetime-local" class="form-control bg-dark text-light border-secondary"
                                id="start_time" name="startTime">
                        </div>

                        <!-- End Time -->
                        <div class="mb-3 col-12 col-md-6">
                            <label for="end_time" class="form-label text-secondary">End Time : {{ $game->endTime }}</label>
                            <input type="datetime-local" class="form-control bg-dark text-light border-secondary"
                                id="end_time" name="endTime">
                        </div>
                    </div>

                </div>

                <h3>Create Article</h3>

                <div id="containerGameArticle">

                    @foreach ($articleGame as $index => $article)
                        <div class="p-5 w-100 border rounded-3 mb-5 cardArticle" style="background-color: #1f1f26;">
                            <div class="position-relative ">
                                <div class="position-absolute" style="top:-40px; right:-40px">
                                    <button type="button" onclick="deleteArticle({{ $article->id }})"
                                        class="btn btn-outline-danger"> Delete Article </button>
                                </div>
                                <div class="row">

                                    <div class="col-12 col-md-4">
                                        <label class="form-label text-secondary">Article Thumbnail</label>
                                        <div class="position-relative border rounded-1 overflow-hidden"
                                            style="height: 250px; background-color:#1f1b1b;">
                                            <div class="position-absolute h-100 w-100 z-0 articleThumbnailPrev">
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle z-10">
                                                <label for="articleThumb_{{ $index + 1 }}"
                                                    class="btn btn-outline-light p-3">
                                                    + Add Thumbnail
                                                </label>
                                                <input type="file" name="artclThmbnl[]"
                                                    class="d-none articleThumbnailInput"
                                                    id="articleThumb_{{ $index + 1 }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label text-secondary">Article Title</label>
                                            <input type="text" name="titleGame[]"
                                                class="form-control h-25 text-light bg-dark border-secondary articleTitle"
                                                placeholder="Enter article title..." value="{{ $article->titleGame }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-secondary">Article Link</label>
                                            <input type="text" name="linkGame[]"
                                                class="form-control h-25 text-light bg-dark border-secondary articleTitle"
                                                placeholder="Enter link..." value="{{ $article->linkGame }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-secondary">Health Tracker</label>
                                            {{-- <input type="text" name="organ[]"
                                                class="form-control h-25 text-light bg-dark border-secondary articleTitle"
                                                placeholder="Enter link..." value="{{ $article->linkGame }}"> --}}
                                            <select name="healthTracker[]"
                                                class="form-control h-25 text-light bg-dark border-secondary "
                                                id="">
                                                <option value="" disabled selected>Select Your Check Target</option>
                                                @foreach ($healthTrackers as $healthTracker)
                                                    <option value="{{ $healthTracker->id }}"
                                                        {{ isset($article) && $article->healthTracker == $healthTracker->id ? 'selected' : '' }}>
                                                        {{ $healthTracker->organ }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-secondary">Article Description</label>
                                            <textarea class="form-control  text-light bg-dark border-secondary articleDescription" rows="10"
                                                style="height:77px" name="artclDesc[]" placeholder="Enter article description...">{{ $article->desc }}</textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <input type="hidden" value="{{ $article->id }}" name="articleId[]">
                        </div>
                    @endforeach

                </div>

                <div class="w-100 d-flex justify-content-between">
                    <p class="my-auto">Total Article<span id="totalArticle"></span></p>
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success p-3">+ Save Game</button>
                        <button type="button" class="btn btn-primary p-3" id="addGameArticle">+ Add Game
                            Article</button>
                        <a href=" {{ route('games.index') }} " class="btn btn-danger p-3">Back</a>
                    </div>
                </div>

            </form>
        </div>


    </section>

    <script>
        const btnThbmnl = document.getElementById('btnAddThumbnail');
        const preview = document.getElementById('thumbnailPrev');
        const thumbnailGame = "{{ asset('images/games/' . $game->thumbnail) }}";
        let img = null;
        let removeImg = null

        if (thumbnailGame) {
            img = document.createElement('img');
            img.src = thumbnailGame;
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'cover';
            preview.appendChild(img);

            removeImg = document.createElement('div');
            removeImg.classList.add('btn', 'btn-sm', 'btn-danger', 'position-absolute', 'z-10');
            removeImg.style.top = '5px';
            removeImg.style.right = '5px';
            removeImg.textContent = 'delete';
            preview.appendChild(removeImg);

            removeImg.addEventListener('click', () => {
                img.src = thumbnailGame;
                btnThbmnl.value = "";
            });

        }

        btnThbmnl.addEventListener('change', function(e) {

            const file = this.files[0];

            if (file) {
                const reader = new FileReader()
                reader.onload = function(event) {
                    // preview.innerHTML = '';

                    if (!img) {
                        img = document.createElement('img');
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'cover';
                        preview.appendChild(img);

                        const removeImg = document.createElement('div');
                        removeImg.classList.add('btn', 'btn-sm', 'btn-danger', 'position-absolute', 'z-10')
                        removeImg.style.top = '5px';
                        removeImg.style.right = '5px';
                        removeImg.textContent = 'delete';
                        preview.appendChild(removeImg)

                        removeImg.addEventListener('click', () => {
                            img.src = thumbnailGame;
                            btnThbmnl.value = "";
                        });

                    }
                    img.src = event.target.result;
                }

                reader.readAsDataURL(file);
            } else if (img) {
                img.remove();
                img = null;
            }


        })

        const startTime = document.getElementById('start_time');
        const endTime = document.getElementById('end_time');

        const lastEndTime = '{{ $lastEndTime }}';
        const lastEndDate = new Date(lastEndTime)

        function getLocalDatetimeString(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');

            return `${year}-${month}-${day}T${hours}:${minutes}`;
        }

        minDate = new Date(lastEndDate.getFullYear(), lastEndDate.getMonth(), lastEndDate.getDate() + 1)

        startTime.min = getLocalDatetimeString(minDate);

        if (endTime.value && endTime.value < startTime.value) {
            endTime.value = startTime.value;
        }

        const oldStartTime = '{{ $game->startTime }}';
        endTime.min = oldStartTime;

        startTime.addEventListener('input', function() {
            if (endTime.value && endTime.value < startTime.value) {
                endTime.value = startTime.value;
            }

            endTime.min = startTime.value;
        })


        startTime.addEventListener('change', function() {
            endTime.value = null

            if (startTime.value !== oldStartTime) {
                endTime.required = true;
            } else {
                endTime.required = false;
            }
        })


        const addGameArticle = document.getElementById('addGameArticle');
        const totalArticle = document.getElementById('totalArticle');
        const containerGameArticle = document.getElementById('containerGameArticle');
        const articleGames = @json($articleGame);
        let articleCount = ' ' + 0;
        if (articleGames.length > 0) {
            articleCount = ' ' + articleGames.length
        }
        totalArticle.textContent = articleCount

        addGameArticle.addEventListener('click', function() {
            if (articleCount >= 7) {

                Swal.fire({
                    title: '<strong>🚨 Alert!</strong>',
                    html: '<p>Articles cannot be more than seven!</p><small>Please remove some before adding new ones.</small>',
                    icon: 'warning',
                    showCloseButton: true,
                    showCancelButton: false,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    focusConfirm: false,
                    customClass: {
                        popup: 'swal-dark-popup'
                    }
                });;
                return;
            } else {
                if (articleCount >= 1) {
                    articleCount++
                    totalArticle.textContent = `s ${articleCount}`;
                } else {
                    articleCount++
                    totalArticle.textContent = ` ${articleCount}`;
                }

                const articleContainerId = 'articleThumb_' + articleCount;

                const articleDiv = document.createElement('div');
                articleDiv.classList.add('p-5', 'w-100', 'border', 'rounded-3', 'mb-5', 'cardArticle');
                articleDiv.style.backgroundColor = '#1f1f26';

                articleDiv.innerHTML = `
                       <div class="position-relative ">
                        <div class="position-absolute" style=" top:-40px; right:-40px" > 
                          <button type="button" onclick="deleteArticleDOM(event)" class="btn btn-outline-danger">Delete Article</button>
                        </div>
                         <div class="row">

                            <div class="col-12 col-md-4">
                                <label class="form-label text-secondary">Article Thumbnail</label>
                                <div class="position-relative border rounded-1 overflow-hidden" style="height: 250px; background-color:#1f1b1b;">
                                    <div class="position-absolute h-100 w-100 z-0 articleThumbnailPrev"></div>
                                    <div class="position-absolute top-50 start-50 translate-middle z-10">
                                        <label for="${articleContainerId}" class="btn btn-outline-light p-3">+ Add Thumbnail</label>
                                        <input type="file" name="artclThmbnl[]" class="d-none articleThumbnailInput" id="${articleContainerId}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-8">
                                <div class="mb-3">
                                    <label class="form-label text-secondary">Article Title</label>
                                    <input type="text" name="titleGame[]" class="form-control h-25 text-light bg-dark border-secondary articleTitle" placeholder="Enter article title...">
                                </div>
                                          <div class="mb-3">
                                            <label class="form-label text-secondary">Article Link</label>
                                            <input type="text" name="linkGame[]"
                                                class="form-control h-25 text-light bg-dark border-secondary articleTitle"
                                                placeholder="Enter link..." >
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label text-secondary">Health Tracker</label>
                                            <select name="healthTracker[]" class="form-control h-25 text-light bg-dark border-secondary healthSelect">
                                                <option value="" disabled selected>Select Your Check Target</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label text-secondary">Article Description</label>
                                            <textarea class="form-control  text-light bg-dark border-secondary articleDescription" rows="10"
                                                style="height:77px" name="artclDesc[]" placeholder="Enter article description..."></textarea>
                                        </div>
                            </div>
                        </div>
                       </div>
                    `;

                const healthTrackers = @json($healthTrackers);

                const selectElement = articleDiv.querySelector('.healthSelect');
                healthTrackers.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.organ;
                    selectElement.appendChild(option);
                });


                containerGameArticle.appendChild(articleDiv);

                thumbnailArticle(articleDiv)
            }
        })


        function thumbnailArticle(card, idx) {
            const input = card.querySelector('.articleThumbnailInput');
            const preview = card.querySelector('.articleThumbnailPrev');

            let imgArtcl = null;

            const baseArticleThumbnailPath = "{{ asset('images/articles') }}";

            const thumbnailArticle = (articleGames[idx] && articleGames[idx].thumbnail) ?
                `${baseArticleThumbnailPath}/${articleGames[idx].thumbnail}` : null;

            if (thumbnailArticle) {
                imgArtcl = document.createElement('img');
                imgArtcl.src = thumbnailArticle;
                imgArtcl.style.width = '100%';
                imgArtcl.style.height = '100%';
                imgArtcl.style.objectFit = 'cover';
                preview.appendChild(imgArtcl);

                removeImg = document.createElement('div');
                removeImg.classList.add('btn', 'btn-sm', 'btn-danger', 'position-absolute', 'z-10');
                removeImg.style.top = '5px';
                removeImg.style.right = '5px';
                removeImg.textContent = 'delete';
                preview.appendChild(removeImg);

                removeImg.addEventListener('click', () => {
                    imgArtcl.src = thumbnailArticle;
                    btnThbmnl.value = "";
                });
            }

            input.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        if (!imgArtcl) {
                            imgArtcl = document.createElement('img');
                            imgArtcl.style.width = '100%';
                            imgArtcl.style.height = '100%';
                            imgArtcl.style.objectFit = 'cover';
                            preview.appendChild(imgArtcl);
                        }
                        imgArtcl.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        document.querySelectorAll('.cardArticle').forEach((card, idx) => {
            thumbnailArticle(card, idx);
        });

        function deleteArticleDOM(event) {
            const btnDeleteArticle = event.target;

            const cardArticle = btnDeleteArticle.closest('.cardArticle')

            if (btnDeleteArticle) {
                cardArticle.remove()
                articleCount--
                totalArticle.textContent = `s ${articleCount}`;

                if (articleCount <= 1) {
                    totalArticle.textContent = ` ${articleCount}`;
                }
            }
        }

        function deleteArticle(id) {
            fetch(`{{ url('api/deleteArticle') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => {
                    Swal.fire(
                        'Error!',
                        'Terjadi kesalahan saat menghapus artikel.',
                        'error'
                    );
                });
        }
    </script>
@endsection
