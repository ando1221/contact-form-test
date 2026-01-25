<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;

class ContactController extends Controller
{
    //管理画面一覧（検索）
    public function index(Request $request)
    {
        $contacts = Contact::with('category')
            ->keywordSearch($request->keyword)
            ->genderSearch($request->gender)
            ->categorySearch($request->category_id)
            ->dateSearch($request->date)
            ->paginate(7)
            ->withQueryString();

        $categories = Category::all();

        $contacts = $this->filteredContactsQuery($request)
        ->paginate(7)
        ->withQueryString();

        return view('admin.admin', compact('contacts', 'categories'));
    }

    // 削除
    public function destroy(Contact $contact)
    {
    $contact->delete();

    return redirect()->route('admin.contacts.index');
    }

    // エクスポート
    private function filteredContactsQuery(Request $request)
    {
    return Contact::query()
        ->with('category')
        ->keywordSearch($request->keyword)
        ->genderSearch($request->gender)
        ->categorySearch($request->category_id)
        ->dateSearch($request->date)
        ->orderByDesc('created_at');
    }

    public function export(Request $request)
    {
    $filename = 'contacts_' . now()->format('Ymd_His') . '.csv';

    $headers = [
        'Content-Type'        => 'text/csv; charset=Shift_JIS',
        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
    ];

    $callback = function () use ($request) {
        $out = fopen('php://output', 'w');

        $headerRow = ['お名前', '性別', 'メールアドレス', '電話番号', '住所', '建物名', 'お問い合わせの種類', 'お問い合わせ内容', '作成日'];
        fputcsv($out, array_map(fn($v) => mb_convert_encoding($v, 'SJIS-win', 'UTF-8'), $headerRow));

        $this->filteredContactsQuery($request)
            ->chunk(500, function ($contacts) use ($out) {
                foreach ($contacts as $c) {
                    $row = [
                        $c->last_name . ' ' . $c->first_name,
                        $c->gender_label,
                        $c->email,
                        '="' . ($c->tel ?? '') . '"',
                        $c->address,
                        $c->building,
                        optional($c->category)->content ?? '',
                        $c->detail,
                        optional($c->created_at)->format('Y-m-d H:i:s'),
                    ];

                    $row = array_map(fn($v) => mb_convert_encoding((string)$v, 'SJIS-win', 'UTF-8'), $row);
                    fputcsv($out, $row);
                }
            });

        fclose($out);
    };

    return response()->stream($callback, 200, $headers);
    }
}