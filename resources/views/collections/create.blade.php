<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Collection</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="{{ asset('assets/css/style.css') }}"
    >

</head>

<body>

    @include('partials.navbar')


    <section class="py-5" style="background-color: #d8f3dc;">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-md-8">

                    <div class="card shadow-sm">

                        <div class="card-body p-4" style="background-color: #081c15;">

                            <h2 class="mb-4 text-center" style="color: #d8f3dc;">
                                Add New Collection
                            </h2>


                            @if ($errors->any())

                                <div class="alert alert-danger">

                                    <ul class="mb-0">

                                        @foreach ($errors->all() as $error)

                                            <li>{{ $error }}</li>

                                        @endforeach

                                    </ul>

                                </div>

                            @endif


                            <form
                                action="{{ route('collections.store') }}"
                                method="POST"
                                enctype="multipart/form-data"
                            >

                                @csrf


                                <!-- Title -->

                                <div class="mb-3">

                                    <label class="form-label" style="color: #d8f3dc;">
                                        Collection Title
                                    </label>

                                    <input
                                        type="text"
                                        name="title"
                                        class="form-control"
                                        value="{{ old('title') }}"
                                        placeholder="Enter collection title"
                                        required
                                        style="background-color: #d8f3dc;"
                                    >

                                </div>


                                <!-- Description -->

                                <div class="mb-3">

                                    <label class="form-label" style="color: #d8f3dc;">
                                        Description
                                    </label>

                                    <textarea
                                        name="body"
                                        class="form-control"
                                        rows="5"
                                        placeholder="Enter collection description"
                                        required
                                        style="background-color: #d8f3dc;"
                                    >{{ old('body') }}</textarea>

                                </div>


                                <!-- Image -->

                                <div class="mb-3">

                                    <label class="form-label" style="color: #d8f3dc;">
                                        Collection Image
                                    </label>

                                    <input
                                        type="file"
                                        name="image"
                                        class="form-control"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        style="background-color: #d8f3dc;"
                                    >

                                </div>


                                <!-- Price -->

                                <div class="mb-3">

                                    <label class="form-label" style="color: #d8f3dc;">
                                        Price
                                    </label>

                                    <input
                                        type="number"
                                        name="price"
                                        class="form-control"
                                        value="{{ old('price') }}"
                                        min="0"
                                        step="0.01"
                                        placeholder="Enter price"
                                        required
                                        style="background-color: #d8f3dc;"
                                    >

                                </div>


                                <!-- Category -->

                                <div class="mb-4">

                                    <label class="form-label" style="color: #d8f3dc;">
                                        Category
                                    </label>

                                    <select
                                        name="category"
                                        class="form-select"
                                        style="color: #081c15;"
                                        required
                                    >

                                        <option value="">
                                            Select Category
                                        </option>

                                        <option value="Men">
                                            Men
                                        </option>

                                        <option value="Women">
                                            Women
                                        </option>

                                        <option value="Shoes">
                                            Shoes
                                        </option>

                                        <option value="Watches">
                                            Watches
                                        </option>

                                        <option value="Accessories">
                                            Accessories
                                        </option>

                                    </select>

                                </div>


                                <!-- Submit -->

                                <div class="d-flex gap-2">

                                    <button
                                        type="submit"
                                        class="btn btn-outline-success"
                                    >
                                        Add Collection
                                    </button>

                                    <a
                                        href="{{ route('collections') }}"
                                        class="btn btn-outline-secondary"
                                    >
                                        Cancel
                                    </a>

                                </div>


                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    @include('partials.footer')


</body>

</html>