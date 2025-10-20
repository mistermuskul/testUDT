<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Product::query();

            // Фильтрация по названию
            if ($request->has('name') && !empty($request->name)) {
                $query->byName($request->name);
            }

            // Фильтрация по артикулу
            if ($request->has('art') && !empty($request->art)) {
                $query->byArt($request->art);
            }

            // Фильтрация по цене
            if ($request->has('min_price') || $request->has('max_price')) {
                $query->byPriceRange($request->min_price, $request->max_price);
            }

            // Сортировка
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Пагинация
            $perPage = $request->get('per_page', 15);
            $products = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $products,
                'message' => 'Товары успешно получены'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении товаров: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'art' => 'required|string|max:100|unique:products,art',
                'price' => 'required|numeric|min:0',
                'quantity' => 'required|integer|min:0',
            ], [
                'name.required' => 'Название товара обязательно',
                'name.max' => 'Название товара не должно превышать 255 символов',
                'art.required' => 'Артикул обязателен',
                'art.max' => 'Артикул не должен превышать 100 символов',
                'art.unique' => 'Товар с таким артикулом уже существует',
                'price.required' => 'Цена обязательна',
                'price.numeric' => 'Цена должна быть числом',
                'price.min' => 'Цена не может быть отрицательной',
                'quantity.required' => 'Количество обязательно',
                'quantity.integer' => 'Количество должно быть целым числом',
                'quantity.min' => 'Количество не может быть отрицательным',
            ]);

            $product = Product::create($validated);

            return response()->json([
                'success' => true,
                'data' => $product,
                'message' => 'Товар успешно создан'
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании товара: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $product = Product::findOrFail($id);

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'art' => 'sometimes|required|string|max:100|unique:products,art,' . $id,
                'price' => 'sometimes|required|numeric|min:0',
                'quantity' => 'sometimes|required|integer|min:0',
            ], [
                'name.required' => 'Название товара обязательно',
                'name.max' => 'Название товара не должно превышать 255 символов',
                'art.required' => 'Артикул обязателен',
                'art.max' => 'Артикул не должен превышать 100 символов',
                'art.unique' => 'Товар с таким артикулом уже существует',
                'price.required' => 'Цена обязательна',
                'price.numeric' => 'Цена должна быть числом',
                'price.min' => 'Цена не может быть отрицательной',
                'quantity.required' => 'Количество обязательно',
                'quantity.integer' => 'Количество должно быть целым числом',
                'quantity.min' => 'Количество не может быть отрицательным',
            ]);

            $product->update($validated);

            return response()->json([
                'success' => true,
                'data' => $product->fresh(),
                'message' => 'Товар успешно обновлен'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors()
            ], 422);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Товар не найден'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении товара: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Товар успешно удален'
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Товар не найден'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении товара: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $product = Product::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $product,
                'message' => 'Товар успешно получен'
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Товар не найден'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении товара: ' . $e->getMessage()
            ], 500);
        }
    }
}
