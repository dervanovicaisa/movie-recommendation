
<div class="container py-4">

    <div class="row">

        @foreach ($movie_search as $movie)

            <div class="col-6 col-md-4 col-lg-3 mb-4">

                <div class="card h-100 shadow-sm border-0">

                    <!-- Movie poster -->
                    <a href="{{ route('movie.show', $movie->show->id) }}">

                        @if($movie->show->image != null)
                            <img
                                class="card-img-top"
                                src="{{ $movie->show->image->original }}"
                                alt="{{ $movie->show->name }}"
                                style="height: 350px; object-fit: cover;"
                            >
                        @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center"
                                 style="height: 350px;">
                                <span class="text-white">No image available</span>
                            </div>
                        @endif

                    </a>

                    <!-- Movie information -->
                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title font-weight-bold">
                            {{ $movie->show->name }}
                        </h5>

                        <!-- Watch status -->
                        <div class="mt-auto">

                            <label class="small text-muted mb-1">
                                Watching status
                            </label>

                            <select name="mark"
                                    class="form-control form-control-sm">

                                <option value="watched">Watched</option>
                                <option value="not finished">Not finished</option>
                                <option value="want to watch">Want to watch</option>
                                <option value="watching">Watching</option>

                            </select>

                        </div>

                        <a href="{{ route('movie.show', $movie->show->id) }}"
                           class="btn btn-primary btn-block mt-3">
                            View Movie
                        </a>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>
