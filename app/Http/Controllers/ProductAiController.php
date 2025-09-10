<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Services\AiClientService;

class ProductAiController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    public function generate(Product $product, Request $request, AiClientService $ai)
    {
        $prompt = <<<PROMPT
اكتب وصفًا عربيًا موجزًا وجذابًا لمنتج اسمه "{$product->name}".
الشروط:
- 2 إلى 3 جمل بحد أقصى.
- بلا مبالغة أو وعود مطلقة.
- اذكر فائدة أساسية واحدة واضحة للمستخدم.
PROMPT;

        dd($ai->generateText($prompt));
        try {
            $description = trim($ai->generateText($prompt));
        } catch (\Throwable $e) {
            logger()->error('AI generation failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'تعذر توليد الوصف الآن، حاول لاحقًا.');
        }

        $product->update(['description' => $description]);

        return back()->with('ok', 'تم توليد الوصف بنجاح!');
    }


    public function generateFullProduct(Request $request, AiClientService $ai)
    {
        $prompt = <<<PROMPT
اكتب معلومات منتج كاملة باللغة العربية في تنسيق JSON بالتفصيل التالي:
{
    "name": "اسم المنتج",
    "description": "وصف موجز وجذاب من 2-3 جمل",

}

الشروط:
- اختر منتجًا عشوائيًا مفيدًا
- استخدم أسماء وأوصاف عربية طبيعية
- السعر يجب أن يكون منطقيًا
- لا تضع أي نص إضافي خارج JSON
PROMPT;

        try {
            $jsonResponse = trim($ai->generateText($prompt));

            $jsonStart = strpos($jsonResponse, '{');
            $jsonEnd = strrpos($jsonResponse, '}');

            if ($jsonStart !== false && $jsonEnd !== false) {
                $jsonResponse = substr($jsonResponse, $jsonStart, $jsonEnd - $jsonStart + 1);
            }

            $productData = json_decode($jsonResponse, true);

            if (!$productData || !isset($productData['name'])) {
                throw new \Exception('Invalid JSON response from AI');
            }

            $product = Product::create([
                'name' => $productData['name'],
                'description' => $productData['description'] ?? null,

            ]);

            return back()->with('ok', 'تم إنشاء المنتج بنجاح: ' . $product->name);

        } catch (\Throwable $e) {
            logger()->error('Full product generation failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'تعذر إنشاء المنتج الآن، حاول لاحقًا.');
        }
    }
}
