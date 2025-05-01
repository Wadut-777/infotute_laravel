<?php

namespace App\Imports;

use App\models\Library\LibraryMember;
use App\models\Library\LibraryMemberOutsider;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\RegistersEventListeners;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\BeforeImport;
use Maatwebsite\Excel\Validators\Failure;
use Maatwebsite\Excel\Validators\ValidationException;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class LibraryMemberOutsidersImport implements ToCollection, WithHeadingRow, WithEvents
{
    use Importable,RegistersEventListeners;

    public static function beforeImport(BeforeImport $event)
    {
        // Links : https://github.com/Maatwebsite/Laravel-Excel/issues/1889
        $worksheet = $event->reader->getActiveSheet();
        $highestRow = $worksheet->getHighestRow(); // e.g. 10

        if ($highestRow < 2) {
            $error = \Illuminate\Validation\ValidationException::withMessages([]);
            $failure = new Failure(1, 'rows', [0 => 'Now enough rows!']);
            $failures = [0 => $failure];
            throw new ValidationException($error, $failures);
        }
    }

    /**
     * @param Collection $collection
     * @throws Exception
     */
    public function collection(Collection $collection)
    {
        $generatedOutsidersIdArray = [];
        $filteredCollection = [];

        foreach ($collection as $key => $row) {
            $emptyDataCount = 0;
            foreach ($row as $index => $data) {
                if ($data == '' || $data == null) {
                    $emptyDataCount++;
                } else {
                    $filteredCollection[$key][$index] = $data;
                }
            }
        }
            Validator::make($filteredCollection, [
                '*.full_name' => 'required|regex:"^[A-Za-z\s]{1,}[\.]{0,1}[A-Za-z\s]{0,}$"',
                '*.contact_number' => 'required|min:10|max:10|regex:[^[6-9]\d{9}$]|unique:library_member_outsiders,lmo_contact_number',
                '*.email_id' => 'required|email|unique:library_member_outsiders,lmo_email',
                '*.address' => 'required',
                '*.membership_expiry_date' => 'required',
            ])->validate();

            DB::beginTransaction();

            try{
                foreach ($filteredCollection as $row){
                    $expiryDate = Date::excelToDateTimeObject($row['membership_expiry_date'])->format('Y-m-d');

                    $lmoInsertId = LibraryMemberOutsider::insertGetId([
                        'lmo_full_name' => $row['full_name'],
                        'lmo_contact_number' =>  $row['contact_number'],
                        'lmo_email' =>  $row['email_id'],
                        'lmo_address' =>  $row['address'],
                        'lmo_status' =>  'active',
                        'created_at' => Carbon::now()
                    ]);
//
//           // TODO Create login for library member outsiders
                    $generatedOutsidersIdArray[] = $lmoInsertId; // send email,sms notification
                    $lmMaxId = LibraryMember::max('lm_id');
                    $slNo = 'LM/OUTSIDER/'.sprintf("%05d", ++$lmMaxId).'/'.Carbon::now()->format('d/m/Y');
                    LibraryMember::create([
                        'lm_type' => 'library_member_outsiders',
                        'lm_ref_id' => $lmoInsertId,
                        'lm_unique_id' => $slNo,
                        'lm_activation_date' => Carbon::now(),
                        'lm_expiry_date' => $expiryDate,
                        'lm_status' => 'active',
                    ]);
                }
//$this->checkNum(2);
                DB::commit();
                $this->data = [
                    'status' => 'success',
                    'generatedOutsidersIdArray' => $generatedOutsidersIdArray
                ];
            }catch (Exception $e){
                $this->data = [
                  'status' => 'fail'
                ];
            }
    }

//    public function checkNum($number) {
//        if($number>1) {
//            throw new Exception("Value must be 1 or below");
//        }
//        return true;
//    }
}
