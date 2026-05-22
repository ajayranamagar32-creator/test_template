<div class="bg-white rounded-xl shadow p-6 mt-6">
    <h3 class="text-lg font-semibold mb-4">Leave a Review</h3>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @auth
    <form action="{{ route('product.review.store', $product->id) }}" method="POST" class="space-y-4">
        @csrf

        <!-- Rating -->
        <div>
            <label class="block font-medium mb-1">Your Rating</label>
            <select name="rating" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-orange-400 focus:outline-none">
                <option value="">Select rating</option>
                @for($i=1; $i<=5; $i++)
                    <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                @endfor
            </select>
            @error('rating')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Review Text -->
        <div>
            <label class="block font-medium mb-1">Your Review</label>
            <textarea name="review" rows="4" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-orange-400 focus:outline-none" placeholder="Write your review...">{{ old('review') }}</textarea>
            @error('review')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2 rounded">
            Submit Review
        </button>
    </form>
    @else
    <p class="text-gray-500">Please <a href="{{ route('login') }}" class="text-blue-600 underline">login</a> to leave a review.</p>
    @endauth
</div>