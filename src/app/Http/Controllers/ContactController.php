<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Models\Category;

class ContactController extends Controller
{
    // 入力画面
    public function index()
    {
        $categories = Category::all();

        return view('contact.index', compact('categories'));
    }

    // 確認画面
    public function confirm(ContactRequest $request)
    {
    // ★修正ボタンが押されたら入力画面へ（値保持）
    if ($request->boolean('back')) {
        return redirect()
            ->route('contact.index')
            ->withInput($request->except(['_token', 'back']));
    }
    
    $data = $request->validated();

    $data['tel'] = $request->tel1 . $request->tel2  . $request->tel3;

    // 確認画面用 Contact（保存はしない）
    $contact = new Contact($data);

    // カテゴリを紐づけ
    if (!empty($data['category_id'])) {
        $contact->setRelation('category', Category::find($data['category_id']));
    }

    // data と contact 両方渡す
    return view('contact.confirm', compact('data', 'contact'));
    }


    // 保存 → サンクス
    public function store(ContactRequest $request)
    {
    if ($request->boolean('back')) {
        return redirect()
            ->route('contact.index')
            ->withInput($request->except(['_token', 'back']));
    }

    $data = $request->validated();

    if (empty($data['tel'])) {
        $data['tel'] = $request->tel1 . $request->tel2  . $request->tel3;
    }

    //DBには不要なので消す
    unset($data['tel1'], $data['tel2'], $data['tel3']);

    Contact::create($data);

    return redirect()->route('contact.thanks');
}

public function thanks()
{
    return view('contact.thanks');
}
}

