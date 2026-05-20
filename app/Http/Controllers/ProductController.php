<?php


namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function getAllProducts(Request $request){
        $validator = Validator::make($request->query(), [
            'metadata' => ['sometimes', 'string'],
            'order_by' => ['sometimes', 'in:views,selling, price'],
            'limit' => ['sometimes', 'numeric'],
        ],
        [
            'metadata.string' => 'Metadata must be a string',
            'order_by.in' => 'Order by must be one of: views, selling, price',
            'limit.numeric' => 'Limit must be a number',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->first(),
                'products' => [],
            ], 400);
        }

        if($request->filled('metadata')){
            $rawMetadata = $request->query('metadata');
            $metadata = json_decode($rawMetadata, true);
            if(json_last_error() !== JSON_ERROR_NONE){
                return response()->json([
                    'error' => 'Metadata must be a valid JSON string',
                    'products' => [],
                ], 400);
            }
        }

        $limit = $request->query('limit', 10);
        $orderBy = 'id';

        $query = Product::query();
        if($request->query('orderBy')){
            switch ($request->query('orderBy')) {
                case 'views':
                    $orderBy = 'views-count';
                    break;
                case 'selling':
                    $orderBy = 'sales-count';
                    break;
                case 'price':
                    $orderBy = 'price';
                    break;
            }
        }
        $query->orderBy($orderBy, 'desc');
        $query->with('images');
        $query->limit($limit);

        $produts = $query->get();
        return response()->json([
            'error'=> false,
            'products' => $produts->map(function ($product){
                return [
                    'id' => $product->id,
                    'label' => $product->label,
                    'description' => $product->description,
                    'price' => $product->price,
                    'images' => asset('storage/' . ($product->images->first()->url ?? 'products/default-product.svg')),
                    'liked' => false,
                ];
            })
        ]);
    }
}
