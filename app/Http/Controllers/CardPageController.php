<?php

namespace App\Http\Controllers;

use App\Models\CardPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CardPageController extends Controller
{
    public function card(){
        return view('pages.card.card_create');
    }

    public function store(Request $request){
           $this->validate($request, [
            'title' => 'required|string',
            'sub_title' => 'required|string',
          
        ]);

        $card = new CardPage();
        $card->title = $request->title;
        $card->sub_title = $request->sub_title;
       
        
        $card_file = $request->file('card_image');
        Storage::putFile('public/img/', $card_file);
        $card->card_image = "storage/img/".$card_file->hashName();



        
        
        
  $card->save();

 return redirect()->route('card.page')->with('success',"card page data hass been store successfuly");

    }

    public function list(){
        $card=CardPage::all();
        return view('pages.card.list_card',compact('card'));
    }

    public function edit($id){
        $card=CardPage::find($id);
        return view('pages.card.edit_card',compact('card'));
    }

    public function update(Request $request,$id){
        $this->validate($request, [
            'title' => 'required|string',
            'sub_title' => 'required|string',
          
        ]);

        $card =  CardPage::find($id);
        $card->title = $request->title;
        $card->sub_title = $request->sub_title;
       
        if($request->file('card_image')){
        $card_file = $request->file('card_image');
        Storage::putFile('public/img/', $card_file);
        $card->card_image = "storage/img/".$card_file->hashName();
        }
        



        
        
        
  $card->save();

 return redirect()->route('list.card')->with('success',"card page data hass been update successfuly");

    }

    public function delete($id){
        $card=CardPage::find($id);
        
        $card->delete();

        return redirect()->route('list.page')->with('success', "main page data hass been deltesucessfully");
    }
}
