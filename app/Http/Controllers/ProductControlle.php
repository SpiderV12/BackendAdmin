<?php


namespace App\Http\Controllers;
use App\Contracts\PaymentGateway;
use App\Events\newssevd;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Events\orderCommng;
use App\Events\productdataComing;

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Schema;
use App\Models\Products;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use   PhpAmqpLib\Message\AMQPMessage;
use App\Models\AttributeValues;
use App\Models\Categories;
use App\Models\CategoryAttributes;
use App\Models\ProductDetails;
use Kafka\Produce;
use PhpParser\Node\Expr\List_;
use App\Models\ProductThing;

class ProductControlle extends Controller {


   public function CreateProducr (Request $request){
     if (Schema::hasTable('Products')) {
      $name = $request->input('NameProduct'); 
      $Description  = $request->input('Description'); 
                 

      $price  = $request->input('Price'); 


      $ProductDetailsBrand = $request->input('ProductDetails.Brand');


      $CategoryNameCategory = $request->input("Category.NameCategory");


      $attributes  = $request->input('Category.Attributes');
      $attributes = $request->input('Category.Attributes');

      $imageName = $request->input("ImgeName");
      $Listattributes = [];
     $dataenn  = [
     'IdProduct' => "",
     "NameProduct" => "",
     "Description" => '',
     'Price' => 0,
     'IdCategory' => 0,
    'NameCategory' => "",
    'Brand' => "",
    'attributes' => $Listattributes,
    'productImageURL' => ""
     
     ];
$producrdat =  Products::create([
    'NameProduct' => $name,
    'Description' => $Description,
    'Price' => $price,
    ]);
      print("Product Id " . $producrdat->Id);     

     $dataenn['IdProduct'] = $producrdat->Id;
     $dataenn['NameProduct'] = $producrdat->NameProduct;
     $dataenn['Description'] = $producrdat->Description;
          $dataenn['Price'] = $producrdat->Price;

   $Catgrot = Categories::create([
     'NameCategory' => $CategoryNameCategory
   ]);
     $dataenn['IdCategory'] = $Catgrot->Id;
          $dataenn['NameCategory'] = $Catgrot->NameCategory;

   $prosuctdatail = ProductDetails::create([
     'ProductId' => $producrdat->Id,
     'Brand' => $ProductDetailsBrand,
     'CategoryId' => $Catgrot->Id
   ]);
  $dataenn['Brand'] = $prosuctdatail->Brand;
    
     
      foreach ($attributes  as $attribute) {
             $key = $attribute['Key'];
    $value = $attribute['Value'] ?? '';
        echo "Key: $key, Value: $value\n";

     $CategoryAttribute = CategoryAttributes::create([
    'Key' => $key,
    'CategoryId' =>  $Catgrot->Id
   ]);

    $Attributevaluw =AttributeValues::create([
     'CategoryAttributeId' => $CategoryAttribute->Id,
     'ProductId' => $producrdat->Id,
     'Value' => $value

    ]);
     $Listattributes[$key] = $value;

  };
      $path = "http://127.0.0.1:8000/storage/$imageName";

  $productthing = ProductThing::create([
    'IdProduct'  => $producrdat->Id,
    'ImageURL' => $path
  ]) ;
  $dataenn['attributes'] = $Listattributes;
  $count = count($Listattributes);
          echo "lebh list" . $count  . "\n";
   
$dataenn['productImageURL'] =  $productthing->ImageURL;

$connection = new AMQPStreamConnection('localhost', 5672, 'guest', 'guest');
$channel = $connection->channel();

$datajson = json_encode($dataenn);
// الرسالة (بشكل بسيط)a
$message = new AMQPMessage(
     $datajson,
    ['content_type' => 'application/json',   'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT]
);
// إرسالها إلى الطابور "emails"
$channel->basic_publish($message, '', 'addProduct');
echo " [x] Sent to 'emails'\n";

$channel->close();
$connection->close();
  
   return Products::with(['productDetails' , 'attributeValues'])->find($producrdat->Id) ; 

    }
 else {
    return  'الجدول غير موجود';
   }


   }




  public function DealateProducr (string $name){


$product = Products::where('NameProduct', $name)->first();

if ($product) {
    $product->delete();



   $connection = new AMQPStreamConnection('localhost', 5672, 'guest', 'guest');
$channel = $connection->channel();

// الرسالة (بشكل بسيط)a
$message = new AMQPMessage(
     $name,
    [  'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT]
);
// إرسالها إلى الطابور "emails"
$channel->basic_publish($message, '', 'Delateproducr');
echo " [x] Sent to 'emails'\n";

$channel->close();
$connection->close();



     return "Is DROP ->" . $name;
} else {
  return "Is NOR DROP -> " . $name;
} 


}



public function UpdateProduct(Request  $request){
     
  $name = $request->input('NameProduct'); 
      $Description  = $request->input('Description'); 
      $price  = $request->input('Price'); 
      $iD  = $request->input("Idproduct");
     $product =  Products::with(["productThing" , "attributeValues" , "productDetails"])->find($iD);
      if($product != null){
       $product->Id;
       $product->NameProduct = $name;
       $product->Description = $Description;
       $product->Price = $price;
       $product->save();
        $dataenn  = [
     'IdProduct' => $product->Id,
     "NameProduct" => $name,
     'Description' => $Description, 
     'Price' => $price,
     
     ];
       
   
      $connection = new AMQPStreamConnection('localhost', 5672, 'guest', 'guest');
$channel = $connection->channel();
$datajson = json_encode($dataenn);
$message = new AMQPMessage(
     $datajson,
    ['content_type' => 'application/json',   'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT]
);
$channel->basic_publish($message, '', 'updateproduct');
echo " [x] Sent to 'emails'\n";

$channel->close();
$connection->close();
    
    


   
  };





    
     



  }

}





