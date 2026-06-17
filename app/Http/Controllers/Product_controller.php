<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\product_image;
use App\Models\brands;
use App\Models\subcategory;
use App\Models\Wishlist;
use App\Models\categories;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\product_images;
use App\Http\Controllers\wishlistcontroller;
use App\Models\product_attributes;
class Product_controller extends Controller
{


    // start_category

    public function index_category()
    {
        $categories = categories::all();

        return view('admin.category', compact('categories'));
    }


    public function store_category(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'slug' => 'required|unique:categories,slug',
            'image' => 'nullable|image',
        ]);

        $img = null;

        if ($request->hasFile('image')) {
            $img = $request->file('image')->store('category', 'public');
        }

        categories::create([
            'name' => $request->name,
            'description' => $request->description,
            'slug' => $request->slug,
            'image' => $img,
        ]);

        return redirect()->back()->with('success', 'Category added successfully');
    }

    public function destroy_category($id)
    {
        $category = categories::findOrFail($id);
        $category->delete();

        return redirect()->back();
    }
    public function edit_category($id)
    {
        $category = categories::findOrFail($id);
        return view('admin.editcategory', compact('category'));
    }
    public function update_category(Request $request, $id)
    {
        $category = categories::findOrFail($id);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'slug' => $request->slug,
        ]);



        return redirect('/admin/category')->with('success', 'Updated');
    }
    // end_catergory




    // start_subcategory

    public function index_subcategory()
    {
        $categories = categories::all();
        $subcategories = subcategory::with('category')->get();

        return view('admin.subcategory', compact('categories', 'subcategories'));
    }


    public function store_subcategory(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required',
            'category_id' => 'required',
        ]);

        $img = null;

        if ($request->hasFile('image')) {
            $img = $request->file('image')->store('subcategory', 'public');
        }

        subcategory::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'image' => $img,
        ]);

        return redirect()->back()->with('success', 'subcategory Added');
    }

    public function destroy_subcategory($id)
    {
        $sub = subcategory::findOrFail($id);
        $sub->delete();

        return redirect()->back()->with('success', 'Deleted');
    }

    public function getSubcategories($categoryId)
    {
        return subcategory::where('category_id', $categoryId)->get();
    }
    // end_subcatergory







    //start brands

    public function index_brands()
    {
        $brands = brands::all();
        return view('admin.brands', compact('brands'));
    }


    public function store_brands(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:brands,slug',
            'logo' => 'nullable|image',
        ]);

        $logo = null;

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo')->store('brands', 'public');
        }

        brands::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'logo' => $logo,
        ]);

        return redirect()->back()->with('success', 'Brand added');
    }


    public function destroy_brands($id)
    {
        $brand = brands::findOrFail($id);
        $brand->delete();

        return redirect()->back()->with('success', 'Deleted');
    }




    // end brands







    // satrt product

    public function index_product()
    {
        $categories = categories::all();
        $subcategories = subcategory::all();
        $brands = brands::all();
        $products = Product::with('images')->get();

        return view('admin.products', compact('categories', 'subcategories', 'brands', 'products'));
    }



    public function store_product(Request $request)
    {
        $mainImage = null;

        if ($request->hasFile('image')) {
            $mainImage = $request->file('image')->store('products', 'public');
        }


        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'brand_id' => 'nullable|exists:brands,id',
        ]);


        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'discount' => $request->discount,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'brand_id' => $request->brand_id,
            'image' => $mainImage, // 👈 هنا

        ]);

        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $path = $image->store('products', 'public');

                product_images::create([
                    'product_id' => $product->id,
                    'image' => $path,
                ]);
            }
        }


   // 👇 هنا تحط الكود ده مباشرة
    foreach ($request->sizes ?? [] as $size) {
        product_attributes::create([
            'product_id' => $product->id,
            'type' => 'size',
            'value' => $size,
        ]);
    }

    foreach ($request->colors ?? [] as $color) {
        product_attributes::create([
            'product_id' => $product->id,
            'type' => 'color',
            'value' => $color,
        ]);
    }

        return redirect('/home');
    }



    // end product

    //start sohw product  {{home}}
    public function home()
    {
        $categories = categories::with('products.images')->get();
        $subcategories = subcategory::all();
        $products = Product::with('images')->get();
        $categoryGroups = $categories->chunk(3);
        $topProducts = Product::latest()->take(10)->get();

        $latestProducts = Product::latest()->take(10)->get();

        $bestProducts = Product::take(10)->get(); // مؤقتًا
        return view('home', compact('categories', 'subcategories', 'products', 'categoryGroups', 'topProducts', 'latestProducts', 'bestProducts'));
    }






    //product show
    public function show_product($id)
    {

        $product = Product::with(['images', 'ratings', 'subcategory', 'attributes'])
            ->findOrFail($id);

        $relatedProducts = Product::where('sub_category_id', $product->sub_category_id)
            ->where('id', '!=', $product->id)
            ->take(5)
            ->get();

        $avgRating = round($product->ratings()->avg('rating'), 1);
        $isWishlisted = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->exists();
        return view('product.show', compact('product', 'relatedProducts', 'avgRating', 'isWishlisted'));
    }




    public function show_subcategory($id)
    {
        $subcategory = subcategory::with('products')->findOrFail($id);

        $products = $subcategory->products;

        return view('subcategory.show', compact('subcategory', 'products'));
    }


    // public function show_review($id)
    // {
    //     $product = Product::with([
    //         'images',
    //         'ratings'
    //     ])->findOrFail($id);

    //     return view('product.show',compact('product','relatedProducts','avgRating'));
    // }
}
