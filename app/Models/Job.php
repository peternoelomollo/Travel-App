<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobListing extends Model 
{
//
  protected $table ='job_listings';
}

// use Illuminate\Support\Arr;


//the class name is the single name of the table



//without Eloquent you could use this:

//   public static function all():array
//   {
//     return[
// //       'name' =>'Nalu Foundation',
// // [
// //     [   'id'=>1,
// //         'title'=>'director',
// //     'salary'=>'250k'],
// //      [   'id'=>2,
// //         'title'=>'programer',
// //     'salary'=>'500k'],
// //      [  'id'=>3,
// //         'title'=>'scietist',
// //     'salary'=>'200k'],    
// // ]


//       // [
//       //   'id'=> 1,
//       //   'title'=>'director',
//       //   'salary'=>'$50,000'
//       // ],
//       // [
//       //   'id'=> 2,
//       //   'title'=>'Dev',
//       //   'salary'=>'$50,000'
//       // ],
//       // [
//       //   'id'=> 3,
//       //   'title'=>'Dev_Ops',
//       //   'salary'=>'$50,000'
//       // ],
//     ];
//   }
  
//   public static function find(int $id):array
//   {
//     $jobs= Arr::first(static::all(), fn($jobs) => $jobs['id'] == $id);

//     if(!$jobs){
//       abort(404);
    
//     }
//       return $jobs;
//   }