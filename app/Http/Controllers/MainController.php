<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Container;
use App\Models\House;
use App\Models\Master;
use App\Models\User;
use App\Models\Inv;
use App\Models\Rcpt;
use App\Models\Item;
use App\Models\Ledger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Session;
use Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class MainController extends Controller
{
    public function backup_daily()
    {
        $message = 'Backup Chahiye Tujhy?';
        return view('error')->with(compact('message'));
    }
    public function downloadDatabase()
{
    if (session('level') == 1) {
    // Get all table names from the database
    $tables = DB::select('SHOW TABLES');
    $tables = array_column($tables, 'Tables_in_' . env('DB_DATABASE'));

    // Initialize SQL variable
    $sql = '';

    // Loop through each table
    foreach ($tables as $table) {
        // Truncate the table
        $sql .= "TRUNCATE TABLE $table;\n";

        // Fetch data from the current table
        $data = DB::table($table)->get();

        // If there is data in the table
        if ($data->isNotEmpty()) {
            // Generate SQL insert statements for each row
            foreach ($data as $row) {
                $values = implode("', '", (array)$row);
                $sql .= "INSERT INTO $table VALUES ('$values');\n";
            }
            $sql .= "\n"; // Add a newline between tables
        }
    }

    // Set headers for download
    $headers = [
        'Content-Type' => 'text/plain',
        'Content-Disposition' => 'attachment; filename="database_nsmaputo.sql"',
    ];

    // Return the response
    return Response::make($sql, 200, $headers);
    }
    return redirect()->route('dashboard');
}

    public function csv_upload(Request $request){
        // Validate file input
        $request->validate([
            'csvFile' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        // Open CSV file
        $file = fopen($request->file('csvFile')->getRealPath(), 'r');
        $rowCount = 0;

        while (($row = fgetcsv($file, 1000, ",")) !== false) {
             \Log::info("Processing Row: " . implode(",", $row));

            if (count($row) < 8) {
                continue; // Skip incomplete rows
            }

            list($item, $base, $qty, $cry, $roe, $price, $taxrate, $inv) = $row;

            // Ensure numeric values are properly cast
            $qty = (float) $qty;
            $roe = (float) $roe;
            $price = (float) $price;
            $taxrate = (float) $taxrate;

            // Calculate tax using the tax rate
            $tax = ($qty * $roe * $price) * ($taxrate / 100);

            // Calculate subtotal (including tax)
            $subtotal = ($qty * $roe * $price) + $tax;

            // Fetch master, house, and consignee from invs table
            $invRecord = Inv::where('id', $inv)->first();
            $master = $invRecord->master ?? null;
            $house = $invRecord->house ?? null;
            $consignee = $invRecord->consignee ?? null;
            $addby = $request->session()->get('userid');
            // Insert into database
            Item::create([
                'item' => $item,
                'base' => $base,
                'qty' => $qty,
                'cry' => $cry,
                'roe' => $roe,
                'price' => $price,
                'taxrate' => $taxrate,
                'tax' => $tax,
                'inv' => $inv,
                'master' => $master,
                'house' => $house,
                'consignee' => $consignee,
                'subtotal' => $subtotal,
                'created_by' => $addby, // Get the logged-in user ID
            ]);

            $rowCount++;
        }

        fclose($file);

        return back()->with('success', $rowCount." rows added successfully!");
    }
    public function dashboard()
    {
        return view('dashboard');
    }
    public function login()
    {
        return view('login');
    }
    public function loginPerform(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);
        $gotUser = $request->username;
        $gotPass = $request->password;
        $gotCount = User::where('username', '=', $gotUser)->where('password', '=', $gotPass)->count();
        if ($gotCount == 1) {
            $gotRecord = User::where('username', '=', $gotUser)->where('password', '=', $gotPass)->first();
            $request->session()->put('userid', $gotRecord->id);
            $request->session()->put('username', $gotRecord->username);
            $request->session()->put('usernaam', $gotRecord->name);
            $request->session()->put('approval', $gotRecord->approval);
            $request->session()->put('level', $gotRecord->level);
            return redirect('/');
        } else {
            return Redirect::back()->withErrors(['msg' => 'Username / Password Incorrect']);
        }
    }
    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/');
    }

    /*Shipments Functions*/
    public function shipments()
    {
        if (session('level') >= 1) {
            $masters = Master::withCount('containers', 'houses')->get();
            $vessels = Master::distinct()->pluck('vvoy');
            $pors = Master::distinct()->pluck('por');
            $pols = Master::distinct()->pluck('pol');
            $pods = Master::distinct()->pluck('pod');
            $podels = Master::distinct()->pluck('podel');
            $hpors = House::distinct()->pluck('por');
            $hpols = House::distinct()->pluck('pol');
            $hpods = House::distinct()->pluck('pod');
            $hpodels = House::distinct()->pluck('podel');
            $hshippers = House::distinct()->pluck('shipper');
            $hnotifys = House::distinct()->pluck('notify');
            $clients = Client::all();
            $lines = Master::distinct()->pluck('line');
            $etypes = Master::distinct()->pluck('etype');
            $houses = House::with('invs')->get();
            $conts = Container::all();
            $master_active = 'active';
            $master_show = 'show';
            return view('shipments')->with(compact(
                'masters',
                'houses',
                'conts',
                'vessels',
                'pors',
                'pols',
                'pods',
                'podels',
                'hpors',
                'hpols',
                'hpods',
                'hpodels',
                'hshippers',
                'hnotifys',
                'clients',
                'lines',
                'etypes',
                'master_active',
                'master_show'
            ));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function master_filter(Request $request)
    {
        if (session('level') >= 1) {
            $masters = Master::withCount('containers', 'houses');
            if ($request->filled('MetdFrom')) {
                $masters->where('etd', '>=', date('Y-m-d', strtotime($request->input('MetdFrom'))));
            }
            if ($request->filled('MetdTo')) {
                $masters->where('etd', '<=', date('Y-m-d', strtotime($request->input('MetdTo'))));
            }
            if ($request->filled('MetaFrom')) {
                $masters->where('eta', '>=', date('Y-m-d', strtotime($request->input('MetaFrom'))));
            }
            if ($request->filled('MetaTo')) {
                $masters->where('eta', '<=', date('Y-m-d', strtotime($request->input('MetaTo'))));
            }
            if ($request->filled('Mvvoy')) {
                $masters->where('vvoy', $request->input('Mvvoy'));
            }
            if ($request->filled('Mbtype')) {
                $masters->where('btype', $request->input('Mbtype'));
            }
            if ($request->filled('Msurrender')) {
                $masters->where('surrender', $request->input('Msurrender'));
            }
            if ($request->filled('Manf')) {
                $masters->where('anf', $request->input('Manf'));
            }
            if ($request->filled('Minv')) {
                if ($request->input('Minv') == 'Pending') {
                    $masters->where('inv', '=', null);
                } elseif ($request->input('Minv') == 'Received') {
                    $masters->where('inv', '<>', null);
                }
            }
            if ($request->filled('Mpay')) {
                if ($request->input('Mpay') == 'Pending') {
                    $masters->where('recipt', '=', null);
                } elseif ($request->input('Mpay') == 'Received') {
                    $masters->where('recipt', '<>', null);
                }
            }
            if ($request->filled('Mpor')) {
                $masters->where('por', $request->input('Mpor'));
            }
            if ($request->filled('Mpol')) {
                $masters->where('pol', $request->input('Mpol'));
            }
            if ($request->filled('Mpod')) {
                $masters->where('pod', $request->input('Mpod'));
            }
            if ($request->filled('Mpodel')) {
                $masters->where('podel', $request->input('Mpodel'));
            }
            if ($request->filled('Mdtype')) {
                $masters->where('dtype', $request->input('Mdtype'));
            }
            if ($request->filled('Mline')) {
                $masters->where('line', $request->input('Mline'));
            }
            if ($request->filled('Metype')) {
                $masters->where('etype', $request->input('Metype'));
            }
            $masters = $masters->get();
            $vessels = Master::distinct()->pluck('vvoy');
            $pors = Master::distinct()->pluck('por');
            $pols = Master::distinct()->pluck('pol');
            $pods = Master::distinct()->pluck('pod');
            $podels = Master::distinct()->pluck('podel');
            $lines = Master::distinct()->pluck('line');
            $etypes = Master::distinct()->pluck('etype');
            $hpors = House::distinct()->pluck('por');
            $hpols = House::distinct()->pluck('pol');
            $hpods = House::distinct()->pluck('pod');
            $hpodels = House::distinct()->pluck('podel');
            $hshippers = House::distinct()->pluck('shipper');
            $hnotifys = House::distinct()->pluck('notify');
            $clients = Client::all();
            $houses = House::with('invs')->get();
            $conts = Container::all();
            $master_active = 'active';
            $master_show = 'show';
            return view('shipments')->with(compact('masters', 'houses', 'conts', 'vessels', 'pors', 'pols', 'pods', 'podels','hpors','hpols','hpods','hpodels','hshippers','hnotifys','clients', 'lines', 'etypes', 'master_active', 'master_show'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function houses()
    {
        if (session('level') >= 1) {
            $masters = Master::withCount('containers', 'houses')->get();
            $vessels = Master::distinct()->pluck('vvoy');
            $pors = Master::distinct()->pluck('por');
            $pols = Master::distinct()->pluck('pol');
            $pods = Master::distinct()->pluck('pod');
            $podels = Master::distinct()->pluck('podel');
            $hpors = House::distinct()->pluck('por');
            $hpols = House::distinct()->pluck('pol');
            $hpods = House::distinct()->pluck('pod');
            $hpodels = House::distinct()->pluck('podel');
            $hshippers = House::distinct()->pluck('shipper');
            $hnotifys = House::distinct()->pluck('notify');
            $clients = Client::all();
            $lines = Master::distinct()->pluck('line');
            $etypes = Master::distinct()->pluck('etype');
            $houses = House::with('invs')->get();
            $conts = Container::all();
            $house_active = 'active';
            $house_show = 'show';
            return view('shipments')->with(compact(
                'masters',
                'houses',
                'conts',
                'vessels',
                'pors',
                'pols',
                'pods',
                'podels',
                'hpors',
                'hpols',
                'hpods',
                'hpodels',
                'hshippers',
                'hnotifys',
                'clients',
                'lines',
                'etypes',
                'house_active',
                'house_show'
            ));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }

    public function house_filter(Request $request)
    {
        if (session('level') >= 1) {
            $masters = Master::withCount('containers', 'houses')->get();
            $vessels = Master::distinct()->pluck('vvoy');
            $pors = Master::distinct()->pluck('por');
            $pols = Master::distinct()->pluck('pol');
            $pods = Master::distinct()->pluck('pod');
            $podels = Master::distinct()->pluck('podel');
            $hpors = House::distinct()->pluck('por');
            $hpols = House::distinct()->pluck('pol');
            $hpods = House::distinct()->pluck('pod');
            $hpodels = House::distinct()->pluck('podel');
            $hshippers = House::distinct()->pluck('shipper');
            $hnotifys = House::distinct()->pluck('notify');
            $clients = Client::all();
            $lines = Master::distinct()->pluck('line');
            $etypes = Master::distinct()->pluck('etype');
            $houses = House::with('invs');
            if ($request->filled('HetdFrom')) {
                $houses->where('etd', '>=', date('Y-m-d', strtotime($request->input('HetdFrom'))));
            }
            if ($request->filled('HetdTo')) {
                $houses->where('etd', '<=', date('Y-m-d', strtotime($request->input('HetdTo'))));
            }
            if ($request->filled('HetaFrom')) {
                $houses->where('eta', '>=', date('Y-m-d', strtotime($request->input('HetaFrom'))));
            }
            if ($request->filled('HetaTo')) {
                $houses->where('eta', '<=', date('Y-m-d', strtotime($request->input('HetaTo'))));
            }
            if ($request->filled('Hvvoy')) {
                $vou = $request->input('Hvvoy');
                $houses->whereHas('masterrd', function ($query) use ($vou) {
                    $query->where('vvoy', $vou);
                });
            }
            if ($request->filled('Hbtype')) {
                $houses->where('btype', $request->input('Hbtype'));
            }
            if ($request->filled('Hsurrender')) {
                $houses->where('surrender', $request->input('Hsurrender'));
            }
            if ($request->filled('Hanf')) {
                $houses->where('anf', $request->input('Hanf'));
            }
            if ($request->filled('Hinv')) {
                if ($request->input('Hinv') == 'Pending') {
                    $houses->whereHas('invs', function ($query) {
                        $query->where('type', 'Primary')->where('approved_by', '=', null);
                    });
                } elseif ($request->input('Hinv') == 'Approved') {
                    $houses->whereHas('invs', function ($query) {
                        $query->where('type', 'Primary')->where('approved_by', '<>', null);
                    });
                }
            }
            if ($request->filled('Hpay')) {
                if ($request->input('Hpay') == 'Due') {
                    $houses->whereHas('invs', function ($query) {
                        $query->selectRaw('house, id, sum(due) as total_due')
                            ->groupBy('house', 'id')
                            ->having('total_due', '>=', 1);
                    });
                } elseif ($request->input('Hpay') == 'Paid') {
                    $houses->whereHas('invs', function ($query) {
                        $query->selectRaw('house, id, sum(due) as total_due')
                            ->groupBy('house', 'id')
                            ->having('total_due', '<=', 0);
                    });
                }
            }
            if ($request->filled('Hrtype')) {
                $houses->where('rtype', $request->input('Hrtype'));
            }
            if ($request->filled('Hshipper')) {
                $houses->where('shipper', $request->input('Hshipper'));
            }
            if ($request->filled('Hconsignee')) {
                $houses->where('consignee', $request->input('Hconsignee'));
            }
            if ($request->filled('Hnotify')) {
                $houses->where('notify', $request->input('Hnotify'));
            }
            if ($request->filled('Hpor')) {
                $houses->where('por', $request->input('Hpor'));
            }
            if ($request->filled('Hpol')) {
                $houses->where('pol', $request->input('Hpol'));
            }
            if ($request->filled('Hpod')) {
                $houses->where('pod', $request->input('Hpod'));
            }
            if ($request->filled('Hpodel')) {
                $houses->where('podel', $request->input('Hpodel'));
            }
            if ($request->filled('Hdtype')) {
                $houses->where('dtype', $request->input('Hdtype'));
            }
            if ($request->filled('Hline')) {
                $vou = $request->input('Hline');
                $houses->whereHas('masterrd', function ($query) use ($vou) {
                    $query->where('line', $vou);
                });
            }
            if ($request->filled('Hetype')) {
                $vou = $request->input('Hetype');
                $houses->whereHas('masterrd', function ($query) use ($vou) {
                    $query->where('etype', $vou);
                });
            }

            $houses = $houses->get();
            $conts = Container::all();
            $house_active = 'active';
            $house_show = 'show';
            return view('shipments')->with(compact(
                'masters',
                'houses',
                'conts',
                'vessels',
                'pors',
                'pols',
                'pods',
                'podels',
                'hpors',
                'hpols',
                'hpods',
                'hpodels',
                'hshippers',
                'hnotifys',
                'clients',
                'lines',
                'etypes',
                'house_active',
                'house_show'
            ));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }

    // public function conts()
    // {
    //     $masters = Master::withCount('containers', 'houses')->get();
    //     $vessels = Master::distinct()->pluck('vvoy');
    //     $pors = Master::distinct()->pluck('por');
    //     $pols = Master::distinct()->pluck('pol');
    //     $pods = Master::distinct()->pluck('pod');
    //     $podels = Master::distinct()->pluck('podel');
    //     $lines = Master::distinct()->pluck('line');
    //     $etypes = Master::distinct()->pluck('etype');
    //     $houses = House::all();
    //     $conts = Container::all();
    //     $cont_active = 'active';
    //     $cont_show = 'show';
    //     return view('shipments')->with(compact('masters', 'houses', 'conts', 'vessels', 'pors', 'pols', 'pods', 'podels', 'lines', 'etypes', 'cont_active', 'cont_show'));
    // }

    public function shipments_new()
    {
        return view('shipments-new');
    }
    public function shipments_insert(Request $request)
    {
        if (session('level') >= 1) {
            $request->validate([
                'bl' => 'required',
                'bk' => 'required',
            ]);
            $master = new Master;
            $master->bk = $request->bk;
            $master->bl = $request->bl;
            $master->line = $request->line;
            $master->created_by = $request->session()->get('userid');
            $master->save();
            $saved_id = $master->id;
            return redirect('/shipments/view/' . $saved_id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function shipments_view(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $master = Master::find($id);
            $houses = House::where('master', '=', $id)->with(['clientrd'])->get();
            $clients = Client::all();
            $conts = Container::where('master', '=', $id)->with(['houserd'])->orderBy('house', 'asc')->get();
            return view('shipments-view')->with(compact('master', 'houses', 'clients', 'conts'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function master_update(Request $request)
    {
        if (session('level') >= 1) {
            $master = Master::find($request->edit_id);
            $master->bk = $request->bk;
            $master->bl = $request->bl;
            $master->line = $request->line;
            $master->freight = $request->freight;
            $master->btype = $request->btype;
            $master->surrender = $request->surrender;
            $master->stype = $request->stype;
            $master->dtype = $request->dtype;
            $master->etype = $request->etype;
            $master->por = $request->por;
            $master->pol = $request->pol;
            $master->pod = $request->pod;
            $master->podel = $request->podel;
            $master->vvoy = $request->vvoy;
            $master->etd = $request->etd;
            $master->eta = $request->eta;
            $master->anf = $request->anf;
            $master->inv = $request->inv;
            $master->amount = $request->amount;
            $master->recipt = $request->recipt;
            $master->created_by = $request->session()->get('userid');
            $master->update();
            $house = House::where('master', '=', $request->edit_id)->update(['eta' => $request->eta]);
            return redirect('/shipments/view/' . $request->edit_id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function master_delete(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $master = Master::find($id);
            $master->delete();
            return redirect('/shipments');
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function house_delete(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $house = House::find($id);
            $return2 = $house->master;
            $house->delete();
            return redirect('/shipments/view/' . $return2);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function cont_delete(Request $request, String $id, String $return)
    {
        if (session('level') >= 1) {
            $cont = Container::find($id);
            $cont->delete();
            return redirect('/shipments/view/' . $return);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }

    public function house_new(Request $request)
    {
        if (session('level') >= 1) {
            $house = new House;
            $house->bl = $request->bl;
            $house->freight = $request->freight;
            $house->btype = $request->btype;
            $house->dtype = $request->dtype;
            $house->surrender = $request->surrender;
            $house->release = $request->release;
            $house->por = $request->por;
            $house->pol = $request->pol;
            $house->pod = $request->pod;
            $house->podel = $request->podel;
            $house->etd = $request->etd;
            $house->eta = $request->eta;
            $house->shipper = $request->shipper;
            $house->consignee = $request->consignee;
            $house->notify = $request->notify;
            $house->saddress = $request->saddress;
            $house->caddress = $request->caddress;
            $house->naddress = $request->naddress;
            $house->master = $request->edit_id;
            $house->created_by = $request->session()->get('userid');
            $house->save();
            return redirect('/shipments/view/' . $request->edit_id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function cont_new(Request $request)
    {
        if (session('level') >= 1) {
            $cont = new Container;
            $cont->house = $request->house;
            $cont->master = $request->edit_id;
            $cont->cont = $request->cont;
            $cont->seal = $request->seal;
            $cont->goods = $request->goods;
            $cont->unit = $request->unit;
            $cont->pkg = $request->pkg;
            $cont->weight = $request->weight;
            $cont->cbm = $request->cbm;
            $cont->created_by = $request->session()->get('userid');
            $cont->save();
            return redirect('/shipments/view/' . $request->edit_id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function house_view(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $house = House::where('id', '=', $id)->with(['clientrd'], ['masterrd'])->first();
            $clients = Client::all();
            $conts = Container::where('house', '=', $id)->get();
            $invs = Inv::where('house', '=', $id)->get();
            $due = Inv::where('house', '=', $id)->where('approved_by', '<>', null)->sum('due');
            $rcpts = Rcpt::where('house', '=', $id)->with(['invrd'])->orderBy('inv', 'asc')->get();
            return view('house-view')->with(compact('house', 'clients', 'conts', 'invs', 'rcpts', 'due'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function house_update(Request $request)
    {
        if (session('level') >= 1) {
            $house = House::find($request->edit_id);
            $house->bl = $request->bl;
            $house->etd = $request->etd;
            $house->eta = $request->eta;
            $house->freight = $request->freight;
            $house->btype = $request->btype;
            $house->surrender = $request->surrender;
            $house->dtype = $request->dtype;
            $house->release = $request->release;
            $house->por = $request->por;
            $house->pol = $request->pol;
            $house->pod = $request->pod;
            $house->podel = $request->podel;
            $house->shipper = $request->shipper;
            $house->saddress = $request->saddress;
            $house->caddress = $request->caddress;
            $house->notify = $request->notify;
            $house->naddress = $request->naddress;
            $house->created_by = $request->session()->get('userid');
            $house->update();
            return redirect('/house/view/' . $request->edit_id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function cont_view(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $cont = Container::find($id);
            return view('cont-view')->with(compact('cont'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function cont_update(Request $request)
    {
        if (session('level') >= 1) {
            $cont = Container::find($request->edit_id);
            $cont->cont = $request->cont;
            $cont->seal = $request->seal;
            $cont->goods = $request->goods;
            $cont->unit = $request->unit;
            $cont->pkg = $request->pkg;
            $cont->weight = $request->weight;
            $cont->cbm = $request->cbm;
            $cont->update();
            return redirect('/house/view/' . $cont->house);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function inv_new(Request $request, String $id, String $type)
    {
        if (session('level') >= 1) {
            $house = House::find($id);
            $inv = new Inv;
            $inv->house = $house->id;
            $inv->master = $house->master;
            $inv->consignee = $house->consignee;
            $inv->type = $type;
            $inv->created_by = $request->session()->get('userid');
            $inv->save();
            return redirect('/house/view/' . $id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function inv_delete(Request $request, String $id, String $return)
    {
        if (session('level') >= 1) {
            $inv = Inv::find($id);
            $inv->delete();
            return redirect('/house/view/' . $return);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function inv_term(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $inv = Inv::where('id', '=', $id)->with(['clientrd'], ['houserd'], ['createrd'], ['approvedrd'])->first();
            $contno = Container::where('house', '=', $inv->house)->count();
            $unitno = Container::where('house', '=', $inv->house)->sum('unit');
            $total = Item::where('inv', '=', $id)->sum('subtotal');
            $tax = Item::where('inv', '=', $id)->sum('tax');
            $items = Item::where('inv', '=', $id)->get();
            return view('inv-term')->with(compact('inv', 'contno', 'unitno', 'items', 'total', 'tax'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function item_new(Request $request)
    {
        if (session('level') >= 1) {
            $inv = Inv::find($request->inv_id);
            $item = new Item;
            $item->item = $request->item;
            $item->base = $request->base;
            $item->qty = $request->qty;
            $item->cry = $request->cry;
            $item->roe = $request->roeg;
            $item->price = $request->price;
            $item->taxrate = $request->taxrate;
            $item->tax = $request->tax;
            $item->subtotal = $request->subtotal;
            $item->inv = $inv->id;
            $item->master = $inv->master;
            $item->house = $inv->house;
            $item->consignee = $inv->consignee;
            $item->created_by = $request->session()->get('userid');
            $item->save();
            return redirect('/inv/term/' . $request->inv_id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function item_delete(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $item = Item::find($id);
            $return = $item->inv;
            $item->delete();
            return redirect('/inv/term/' . $return);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function item_view(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $item = Item::find($id);
            $inv = Inv::where('id', '=', $item->inv)->first();
            $contno = Container::where('house', '=', $inv->house)->count();
            $unitno = Container::where('house', '=', $inv->house)->sum('unit');
            return view('item-view')->with(compact('item', 'inv', 'contno', 'unitno'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function item_update(Request $request)
    {
        if (session('level') >= 1) {
            $item = Item::find($request->item_id);
            $item->item = $request->item;
            $item->base = $request->base;
            $item->qty = $request->qty;
            $item->cry = $request->cry;
            $item->roe = $request->roeg;
            $item->price = $request->price;
            $item->taxrate = $request->taxrate;
            $item->tax = $request->tax;
            $item->subtotal = $request->subtotal;
            $item->created_by = $request->session()->get('userid');
            $item->update();
            return redirect('/inv/term/' . $request->inv_id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function roe_update(Request $request)
    {
        if (session('level') >= 1) {
            $inv = Inv::find($request->inv_id);
            $inv->roe = $request->roe;
            $inv->created_by = $request->session()->get('userid');
            $inv->update();
            return redirect('/inv/term/' . $request->inv_id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function inv_preview(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $inv = Inv::where('id', '=', $id)->with(['masterrd'], ['houserd'], ['clientrd'], ['approvedrd'])->first();
            $contno = Container::where('house', '=', $inv->house)->count();
            $conts = Container::where('house', '=', $inv->house)->get();
            $items = Item::where('inv', '=', $id)->get();
            $tax = Item::where('inv', '=', $id)->sum('tax');
            $subtotal = Item::where('inv', '=', $id)->sum('subtotal');
            $pdf = Pdf::loadView('inv-preview', compact('inv', 'contno', 'conts', 'items', 'tax', 'subtotal'));
            return $pdf->stream('INVOICE_' . $inv->no . '_BL_' . $inv->houserd->bl . '_' . $inv->clientrd->name . '.pdf');
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function rcpt_preview(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $rcpt = Rcpt::with(['invrd'], ['masterrd'], ['houserd'], ['clientrd'])->find($id);
            $inv = Inv::where('id', '=', $rcpt->inv)->with(['clientrd'], ['houserd'])->first();
            $pdf = Pdf::loadView('rcpt-preview', compact('rcpt', 'inv'));
            return $pdf->stream('RECEIPT_' . $id . '_INV_'.$rcpt->invrd->no.'_BL_'.$rcpt->houserd->bl.'_CLIENT_'.$rcpt->clientrd->name.'.pdf');
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function anf_preview(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $house = House::where('id', '=', $id)->with(['masterrd'], ['clientrd'])->first();
            $conts = Container::where('house', '=', $id)->get();
            $contno = Container::where('house', '=', $id)->count();
            $unitno = Container::where('house', '=', $id)->sum('unit');
            $pkgno = Container::where('house', '=', $id)->sum('pkg');
            $wno = Container::where('house', '=', $id)->sum('weight');
            $mno = Container::where('house', '=', $id)->sum('cbm');
            $pdf = Pdf::loadView('anf-preview', compact('house', 'conts', 'contno', 'unitno', 'pkgno', 'wno', 'mno'));
            return $pdf->stream('ANF_BL_' . $house->bl . '_' . $house->clientrd->name . '.pdf');
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function anf_send(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $house = House::where('id', '=', $id)->with(['masterrd'], ['clientrd'])->first();
            $conts = Container::where('house', '=', $id)->get();
            $contno = Container::where('house', '=', $id)->count();
            $unitno = Container::where('house', '=', $id)->sum('unit');
            $pkgno = Container::where('house', '=', $id)->sum('pkg');
            $wno = Container::where('house', '=', $id)->sum('weight');
            $mno = Container::where('house', '=', $id)->sum('cbm');
            $pdf = Pdf::loadView('anf-preview', compact('house', 'conts', 'contno', 'unitno', 'pkgno', 'wno', 'mno'));
            $filePath = 'public/temp_pdf/ANF_'.$house->bl.'_' . $house->clientrd->name. '.pdf';
            Storage::put($filePath, $pdf->output());
            $ccAddresses = explode(',', $house->clientrd->emailcc);
        $mail = new PHPMailer(true);
        
try {
//Server settings
$mail->isSMTP(); //Send using SMTP
$mail->Host = 'mail.ns-easy.com'; //Set the SMTP server to send through
$mail->SMTPAuth = true; //Enable SMTP authentication
$mail->Username = 'NO_REPLY_MAPUTO@ns-easy.com'; //SMTP username
$mail->Password = '!mp]CsYrLjsd'; //SMTP password
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; //Enable implicit TLS encryption
$mail->Port = 465; //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
//Recipients
$mail->setFrom('NO_REPLY_MAPUTO@ns-easy.com', 'NS-EASY');
$mail->addAddress($house->clientrd->email, $house->clientrd->name);
foreach ($ccAddresses as $ccAddress) {
    $mail->addCC(trim($ccAddress));
}
$mail->addCC('nslogisticsforwarding@gmail.com', 'OPERATIONS');
$mail->addReplyTo('maputo@nsforwarding.com', 'NSLOGIMAPUTO');
$mail->addAttachment(storage_path('app/' . $filePath), 'ANF_' .$house->bl. '_' . $house->clientrd->name . '.pdf');
//Content
$mail->isHTML(true); //Set email format to HTML
$mail->Subject = 'Arrival Notice BL '.$house->bl.' Vessel '.$house->masterrd->vvoy.' - NS Logistics & Forwarding LDA';
$mail->Body = '
<div style="width:100vw;font-family: "Arial", sans-serif; background-color: #f4f4f4; margin: 0; padding-top: 10px;">

        <div
            style="max-width: 600px; margin: 20px auto; padding: 20px; background-color: #ffffff; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
            <img src="https://mz.ns-easy.com/assets/images/ns_maputo_logo.png" style="width:13rem;">
            <h2 style="color: #333;">Arrival Notificaion</h2>

            <p>Dear '.$house->clientrd->id.' - '.$house->clientrd->name.' ,</p>

            <p>Arrival Notice For Your Upcoming Shipment Find Attached</p>
            <p>BL: '.$house->bl.'</p><p> Vessel/Voyage: '.$house->masterrd->vvoy.'</p><p> Estimated Arrival: '.$house->masterrd->eta.' </p><p> Port Of Discharge: '.$house->masterrd->pod.'</p>
            <p style="margin-top: 20px; text-align: center; color: #888;">Thank you for choosing us!<br>Best
                regards,<br>NS Logistics & Forwarding LDA</p>

        </div>

    </div>';

$mail->send();
if (Storage::exists($filePath)) {
            Storage::delete($filePath);
        }

} catch (Exception $e) {
echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
            $housei = House::find($id);
            $housei->anf = 'Sent';
            $housei->update();
            return redirect('/house/view/' . $id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function inv_send(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $inv = Inv::where('id', '=', $id)->with(['masterrd'], ['houserd'], ['clientrd'], ['approvedrd'])->first();
            if($inv->approved_by!=null){
            $contno = Container::where('house', '=', $inv->house)->count();
            $conts = Container::where('house', '=', $inv->house)->get();
            $items = Item::where('inv', '=', $id)->get();
            $tax = Item::where('inv', '=', $id)->sum('tax');
            $subtotal = Item::where('inv', '=', $id)->sum('subtotal');
            $pdf = Pdf::loadView('inv-preview', compact('inv', 'contno', 'conts', 'items', 'tax', 'subtotal'));
            $filePath = 'public/temp_pdf/INVOICE_'.$inv->no.'_BL_'.$inv->houserd->bl.'_' . $inv->clientrd->name. '.pdf';
            Storage::put($filePath, $pdf->output());
            $ccAddresses = explode(',', $inv->clientrd->emailcc);
        $mail = new PHPMailer(true);
        
try {
//Server settings
$mail->isSMTP(); //Send using SMTP
$mail->Host = 'mail.ns-easy.com'; //Set the SMTP server to send through
$mail->SMTPAuth = true; //Enable SMTP authentication
$mail->Username = 'NO_REPLY_MAPUTO@ns-easy.com'; //SMTP username
$mail->Password = '!mp]CsYrLjsd'; //SMTP password
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; //Enable implicit TLS encryption
$mail->Port = 465; //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
//Recipients
$mail->setFrom('NO_REPLY_MAPUTO@ns-easy.com', 'NS-EASY');
$mail->addAddress($inv->clientrd->email, $inv->clientrd->name);
//foreach ($ccAddresses as $ccAddress) {
    //$mail->addCC(trim($ccAddress));
//}
$mail->addCC('nsmaputo.notify@gmail.com', 'BACKUP');
$mail->addCC('nslogisticsforwarding@gmail.com', 'OPERATIONS');
$mail->addReplyTo('maputo@nsforwarding.com', 'NSLOGIMAPUTO');
$mail->addAttachment(storage_path('app/' . $filePath), 'INVOICE_' .$inv->no. '_BL_' .$inv->houserd->bl. '_' . $inv->clientrd->name . '.pdf');
//Content
$mail->isHTML(true); //Set email format to HTML
$mail->Subject = 'INVOICE '.$inv->no.' BL '.$inv->houserd->bl.' Vessel '.$inv->masterrd->vvoy.' - NS Logistics & Forwarding LDA';
$mail->Body = '
<div style="width:100vw;font-family: "Arial", sans-serif; background-color: #f4f4f4; margin: 0; padding-top: 10px;">

        <div
            style="max-width: 600px; margin: 20px auto; padding: 20px; background-color: #ffffff; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
            <img src="https://mz.ns-easy.com/assets/images/ns_maputo_logo.png" style="width:13rem;">
            <h2 style="color: #333;">Invoice Notificaion</h2>

            <p>Dear '.$inv->clientrd->id.' - '.$inv->clientrd->name.' ,</p>

            <p>Invoice For Your Upcoming Shipment Find Attached</p>
            <p>BL: '.$inv->houserd->bl.'</p><p> Vessel/Voyage: '.$inv->masterrd->vvoy.'</p><p> Estimated Arrival: '.$inv->masterrd->eta.' </p><p> Port Of Discharge: '.$inv->masterrd->pod.'</p>
            <p style="margin-top: 20px; text-align: center; color: #888;">Thank you for choosing us!<br>Best
                regards,<br>NS Logistics & Forwarding LDA</p>

        </div>

    </div>';

$mail->send();
if (Storage::exists($filePath)) {
            Storage::delete($filePath);
        }

} catch (Exception $e) {
echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
$invi = Inv::find($id);
$invi->narrate = 'Sent to '.$inv->clientrd->email.' On '.date('d M Y h:i:s A').' By '.$request->session()->get('username').' - '.$request->session()->get('usernaam');
$invi->update();
return redirect('/house/view/' . $inv->houserd->id);
            }else{
                $message = 'Invoice is not yet Approved! Get Invoice Approved first to send it to customer!';
            return view('error')->with(compact('message'));
            }
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function rel_preview(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $house = House::where('id', '=', $id)->with(['masterrd'], ['clientrd'], ['releasedrd'])->first();
            if ($house->rtype == 'Pending') {
                $message = 'Error 404 Release is pending Approval.';
                return view('error')->with(compact('message'));
            } else {
                $conts = Container::where('house', '=', $id)->get();
                $contno = Container::where('house', '=', $id)->count();
                $pdf = Pdf::loadView('rel-preview', compact('house', 'conts', 'contno'));
                return $pdf->stream('RELEASE_BL_' . $house->bl . '_' . $house->clientrd->name . '.pdf');
            }
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function rel_clear(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $house = House::where('id', '=', $id)->with(['masterrd'], ['clientrd'], ['releasedrd'])->first();
            $due = Inv::where('house', '=', $id)->where('approved_by', '<>', null)->sum('due');
            if ($due >= 1) {
                $message = '<span class="text-danger">Payment Pending!</span>';
                return view('error')->with(compact('message'));
            } else {
                if ($house->surrender == 'Pending') {
                    $message = 'Payment Recieved!<br><span class="text-danger">Surrender Pending!</span>';
                    return view('error')->with(compact('message'));
                } else {
                    if ($house->release == null) {
                        $message = 'Payment Recieved!<br>Surrender Done!<br><span class="text-danger">Release Party Not Set!</span>';
                        return view('error')->with(compact('message'));
                    } else {
                        $house->released_at = date('Y-m-d');
                        $house->released_by = $request->session()->get('userid');
                        $house->rtype = 'Release-Clear';
                        $house->update();
                        return redirect('/house/view/' . $id);
                    }
                }
            }
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function rel_approval(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $current = User::find(session('userid'));
            if ($current->approval == 'YES') {
                $house = House::find($id);
                $house->released_at = date('Y-m-d');
                $house->released_by = $request->session()->get('userid');
                $house->rtype = 'Release-Approval';
                $house->update();
                return redirect('/house/view/' . $id);
            } else {
                $message = 'Your Permission Level is not Authorised to Approve this Release. ';
                return view('error')->with(compact('message'));
            }
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function inv_approve(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $inv = Inv::find($id);
            if ($inv->approved_by == null) {
                $invdata = Inv::where('id', '=', $id)->with(['houserd'])->first();
                $lastbalance = 0;
                $maxBalance = Ledger::where('client', '=', $inv->consignee)->orderBy('id', 'desc')->first();
                if ($maxBalance == null) {
                } else {
                    $lastbalance = $maxBalance->balance;
                }
                $total = Item::where('inv', '=', $id)->sum('subtotal');
                $prvRcvd = Rcpt::where('inv', '=', $id)->sum('amount');
                //$maxInv = Inv::max('no');
                //$thisInv = $maxInv + 1;
                $latestInv = Inv::orderBy('no', 'desc')->first();

if ($latestInv) {
    $thisInv = $latestInv->no + 1;
} else {
    // Handle the case where there are no records yet
    $thisInv = 1;
}
                $inv->total = $total;
                $inv->paid = $prvRcvd;
                $inv->due = $total - $prvRcvd;
                $inv->no = $thisInv;
                if ($prvRcvd >= $total) {
                    $inv->status = 'Paid';
                    $inv->narrate = 'Full Amount Paid';
                } elseif ($prvRcvd < $total && $prvRcvd > 0) {
                    $inv->status = 'Partial-Paid';
                    $inv->narrate = 'Balance Pending';
                } elseif ($prvRcvd == 0) {
                    $inv->status = 'Due';
                    $inv->narrate = 'Approved Ready to Send';
                }
                $inv->approved_by = $request->session()->get('userid');
                $inv->approved_at = date('Y-m-d');
                $inv->update();
                $ledger = new Ledger;
                $ledger->narrate = 'Invoice No ' . $thisInv . ' For BL ' . $invdata->houserd->bl . ' Debited';
                $ledger->type = 'Debit';
                $ledger->debit = $total;
                $ledger->balance = $lastbalance + $total;
                $ledger->inv = $id;
                $ledger->client = $inv->consignee;
                $ledger->created_by = $request->session()->get('userid');
                $ledger->save();
                $client = Client::find($invdata->consignee);
                $client->release = $client->release + $total;
                $client->update();
                return redirect('/inv/term/' . $id);
            } else {
                $message = 'Invoice is Already Approved. Cannot Approve Again';
                return view('error')->with(compact('message'));
            }
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function inv_amend(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $inv = Inv::find($id);
            if ($inv->approved_by != null) {
                $invdata = Inv::where('id', '=', $id)->with(['houserd'])->first();
                $lastbalance = 0;
                $maxBalance = Ledger::where('client', '=', $inv->consignee)->orderBy('id', 'desc')->first();
                if ($maxBalance == null) {
                } else {
                    $lastbalance = $maxBalance->balance;
                }
                $thisInv = $invdata->no;
                $thisTotal = $invdata->total;
                $inv->no = null;
                $inv->approved_by = null;
                $inv->approved_at = null;
                $inv->narrate = null;
                $inv->total = 0;
                $inv->paid = 0;
                $inv->due = 0;
                $inv->status = 'Pending';
                $inv->update();

                $ledger = new Ledger;
                $ledger->narrate = 'Invoice No ' . $thisInv . ' For BL ' . $invdata->houserd->bl . ' Cancelled Reversed';
                $ledger->type = 'Credit';
                $ledger->credit = $thisTotal;
                $ledger->balance = $lastbalance - $thisTotal;
                $ledger->inv = $id;
                $ledger->client = $inv->consignee;
                $ledger->created_by = $request->session()->get('userid');
                $ledger->save();
                $client = Client::find($invdata->consignee);
                $client->release = $client->release - $thisTotal;
                $client->update();
                return redirect('/inv/term/' . $id);
            } else {
                $message = 'Invoice is not Approved. Cannot Amend Until Approved';
                return view('error')->with(compact('message'));
            }
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function rcpt_new(Request $request)
    {
        if (session('level') >= 1) {
            $request->validate([
                'inv' => 'required',
                'amount' => 'required',
            ]);
            $inv = Inv::find($request->inv);
            if ($inv->approved_by != null) {
                // Creating New Receipt
                $rcpt = new Rcpt;
                $rcpt->mode = $request->mode;
                $rcpt->amount = $request->amount;
                $rcpt->ref = $request->ref;
                $rcpt->narrate = $request->narrate;
                $rcpt->inv = $inv->id;
                $rcpt->master = $inv->master;
                $rcpt->house = $inv->house;
                $rcpt->consignee = $inv->consignee;
                $rcpt->created_by = $request->session()->get('userid');
                $rcpt->save();
                // Updating Relevent Invoice
                $oldPaid = $inv->paid;
                $newPaid = $oldPaid + $request->amount;
                $toti = $inv->total;
                $newBalance = $toti - $newPaid;
                $inv->paid = $newPaid;
                $inv->due = $newBalance;
                if ($newPaid >= $toti) {
                    $inv->status = 'Paid';
                    $inv->narrate = 'Full Amount Paid';
                } elseif ($newPaid < $toti) {
                    $inv->status = 'Partial-Paid';
                    $inv->narrate = 'Balance Pending';
                } else {
                    $inv->status = 'Due';
                }
                $inv->update();
                //Creating Ledger Entry
                $lastbalance = 0;
                $maxBalance = Ledger::where('client', '=', $inv->consignee)->orderBy('id', 'desc')->first();
                if ($maxBalance == null) {
                } else {
                    $lastbalance = $maxBalance->balance;
                }
                $ledger = new Ledger;
                $ledger->narrate = 'Payment Recieved through' . $request->mode . ' with Ref ' . $request->ref . ' for Invoice ' . $inv->no . ' Credited';
                $ledger->type = 'Credit';
                $ledger->credit = $request->amount;
                $ledger->balance = $lastbalance - $request->amount;
                $ledger->rcpt = $rcpt->id;
                $ledger->client = $inv->consignee;
                $ledger->created_by = $request->session()->get('userid');
                $ledger->save();
                //Update Client Balance
                $client = Client::find($inv->consignee);
                $client->release = $client->release - $request->amount;
                $client->update();
                return redirect('/house/view/' . $inv->house);
            } else {
                $message = 'Invoice is not approved yet. No Payment Can be record on Approval Pending Invoices.';
                return view('error')->with(compact('message'));
            }
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function change_consignee(Request $request, String $hi, String $id)
    {
        if (session('level') >= 1) {
            $house = House::find($hi);
            $invs = Inv::where('house', '=', $hi)->count();
            if ($invs >= 1) {
                $message =  'There is some invoices against this house bl or some receipts generated please follow below steps.<br><br>
            1. if any receipt generated then add new recipt to reverse all that amount<br>
            2. then go to all invoices and click <strong>Amend Invoice</strong> Option<br>
            3. Delete All Invoices in this House BL<br><br>
            Then first select new consignee and update house bl to update that address then again select the new consignee and click <strong>Change Consignee</strong>';
                return view('error')->with(compact('message'));
            } else {
                $house->consignee = $id;
                $house->created_by = $request->session()->get('userid');
                $house->update();
                return redirect('/house/view/' . $hi);
            }
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function client_address(String $id)
    {
        if (session('level') >= 1) {
            $client = Client::find($id);
            return response()->json(['name' => $client->name, 'address' => $client->address, 'country' => $client->country, 'tel' => $client->tel, 'email' => $client->email]);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function accounts()
    {
        if (session('level') >= 1) {
            $clients = Client::all();
            return view('accounts')->with(compact('clients'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function account_new(Request $request)
    {
        if (session('level') >= 1) {
            $request->validate([
                'name' => 'required',
                'address' => 'required',
                'country' => 'required',
                'email' => 'required',
            ]);
            $client = new Client;
            $client->name = $request->name;
            $client->address = $request->address;
            $client->country = $request->country;
            $client->email = $request->email;
            $client->tel = $request->tel;
            $client->whatsapp = $request->whatsapp;
            $client->contact = $request->contact;
            $client->save();
            return redirect('/accounts');
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function account_view(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $client =  Client::find($id);
            return view('account-view')->with(compact('client'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function account_update(Request $request)
    {
        if (session('level') >= 1) {
            $client = Client::find($request->id);
            $client->name = $request->name;
            $client->address = $request->address;
            $client->country = $request->country;
            $client->email = $request->email;
            $client->reg = $request->reg;
            $client->emailcc = $request->emailcc;
            $client->tel = $request->tel;
            $client->whatsapp = $request->whatsapp;
            $client->contact = $request->contact;
            $client->notes = $request->notes;
            $client->update();
            return redirect('/account/view/' . $request->id);
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function account_ledger(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $client = Client::find($id);
            $ledgers = Ledger::where('client', '=', $id)->get();
            $open = Ledger::where('client', '=', $id)->orderBy('id', 'asc')->first();
            $close = Ledger::where('client', '=', $id)->orderBy('id', 'desc')->first();
            return view('account-ledger')->with(compact('client', 'ledgers', 'open', 'close'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function account_ledger_filter(Request $request)
    {
        if (session('level') >= 1) {
            $client = Client::find($request->id);

            $startDate = $request->input('fromDate');
            $endDate = $request->input('toDate');
            $clienti = $request->input('id');
            $query = Ledger::query();
            if ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            }
            if ($clienti) {
                $query->where('client', $clienti);
            }
            $ledgers = $query->get();

            $open = Ledger::where('client', '=', $request->id)->orderBy('id', 'asc');
            if ($startDate) {
                $open->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $open->whereDate('created_at', '<=', $endDate);
            }
            $open = $open->first();
            $close = Ledger::where('client', '=', $request->id)->orderBy('id', 'desc');
            if ($startDate) {
                $close->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $close->whereDate('created_at', '<=', $endDate);
            }
            $close = $close->first();
            return view('account-ledger')->with(compact('client', 'ledgers', 'open', 'close'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function account_statement(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $client = Client::find($id);
            $houses = House::where('consignee', '=', $id)->with('masterrd', 'clientrd', 'invs')->withCount('containers')->get();
            return view('account-statement')->with(compact('client', 'houses'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function account_statement_filter(Request $request)
    {
        if (session('level') >= 1) {
            $client = Client::find($request->id);
            $fromDate = $request->input('fromDate');
            $toDate = $request->input('toDate');
            $releasedType = $request->input('rtype');
            $paymentStatus = $request->input('pay');

            $houses = House::where('consignee', '=', $request->id)->with('masterrd', 'clientrd', 'invs')->withCount('containers')
                ->whereHas('invs', function ($query) use ($fromDate, $toDate, $paymentStatus) {
                    $query->select('house', DB::raw('SUM(due) as total_due'))
                        ->where('approved_by', '<>', null);

                    if (!empty($fromDate)) {
                        $query->where('approved_at', '>=', date('Y-m-d', strtotime($fromDate)));
                    }

                    if (!empty($toDate)) {
                        $query->where('approved_at', '<=', date('Y-m-d', strtotime($toDate)));
                    }

                    if ($paymentStatus === 'Paid') {
                        $query->groupBy('house')->havingRaw('total_due = 0');
                    } elseif ($paymentStatus === 'Due') {
                        $query->groupBy('house')->havingRaw('total_due > 0');
                    }
                });

            if (!empty($releasedType)) {
                $houses = $houses->where('rtype', '=', $releasedType);
            }

            $houses = $houses->has('invs')->get();

            return view('account-statement')->with(compact('client', 'houses'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function account_statement_preview(Request $request)
    {
        if (session('level') >= 1) {
            $client = Client::find($request->id);
            $fromDate = $request->input('fromDate');
            $toDate = $request->input('toDate');
            $releasedType = $request->input('rtype');
            $paymentStatus = $request->input('pay');

            $houses = House::where('consignee', '=', $request->id)->with('masterrd', 'clientrd', 'invs')->withCount('containers')
                ->whereHas('invs', function ($query) use ($fromDate, $toDate, $paymentStatus) {
                    $query->select('house', DB::raw('SUM(due) as total_due'))
                        ->where('approved_by', '<>', null);

                    if (!empty($fromDate)) {
                        $query->where('approved_at', '>=', date('Y-m-d', strtotime($fromDate)));
                    }

                    if (!empty($toDate)) {
                        $query->where('approved_at', '<=', date('Y-m-d', strtotime($toDate)));
                    }

                    if ($paymentStatus === 'Paid') {
                        $query->groupBy('house')->havingRaw('total_due = 0');
                    } elseif ($paymentStatus === 'Due') {
                        $query->groupBy('house')->havingRaw('total_due > 0');
                    }
                });

            if (!empty($releasedType)) {
                $houses = $houses->where('rtype', '=', $releasedType);
            }

            $houses = $houses->get();

            $pdf = Pdf::loadView('account-statement-preview', compact('client', 'houses'));
            $pdf->setPaper('a4', 'landscape');
            return $pdf->stream('STATEMENT_' . $client->name . '.pdf');
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function account_ledger_preview(Request $request)
    {
        if (session('level') >= 1) {
            $client = Client::find($request->id);

            $startDate = $request->input('fromDate');
            $endDate = $request->input('toDate');
            $clienti = $request->input('id');
            $query = Ledger::query();
            if ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            }
            if ($clienti) {
                $query->where('client', $clienti);
            }
            $ledgers = $query->get();

            $open = Ledger::where('client', '=', $request->id)->orderBy('id', 'asc');
            if ($startDate) {
                $open->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $open->whereDate('created_at', '<=', $endDate);
            }
            $open = $open->first();
            $close = Ledger::where('client', '=', $request->id)->orderBy('id', 'desc');
            if ($startDate) {
                $close->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $close->whereDate('created_at', '<=', $endDate);
            }
            $close = $close->first();
            $pdf = Pdf::loadView('account-ledger-preview', compact('client', 'ledgers', 'open', 'close'));
            return $pdf->stream('LEDGER_' . $client->name . '.pdf');
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function finance()
    {
        if (session('level') >= 1) {
            return view('finance');
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function reports()
    {
        if (session('level') >= 1) {
            $clients = Client::whereHas('houses', function ($query) {
                $query->whereDate('eta', '>=', now()->toDateString());
            })->get();
            $clients = $clients->unique();
            return view('reports')->with(compact('clients'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function report_upcoming_preview(Request $request, String $id)
    {
        if (session('level') >= 1) {
            $client = Client::find($id);
            $houses = House::where('consignee', '=', $id)->whereDate('eta', '>=', now())->with('masterrd', 'clientrd')->withCount('containers')->orderBy('eta')->get();
            $pdf = Pdf::loadView('report-upcoming', compact('client', 'houses'));
            $pdf->setPaper('a4', 'landscape');
            return $pdf->stream('UPCOMING_SHIPMENTS_' . $client->name . '.pdf');
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function report_upcoming_send(Request $request, String $id, String $type = null)
    {
        if (session('level') >= 1) {
            $client = Client::find($id);
            $houses = House::where('consignee', '=', $id)->whereDate('eta', '>=', now())->with('masterrd', 'clientrd')->withCount('containers')->orderBy('eta')->get();
            $pdf = Pdf::loadView('report-upcoming', compact('client', 'houses'));
            $pdf->setPaper('a4', 'landscape');
            $filePath = 'public/temp_pdf/SHIPMENTS_REPORT_'.date('d_m_Y').'_' . $client->name. '.pdf';
            Storage::put($filePath, $pdf->output());
            $ccAddresses = explode(',', $client->emailcc);
        $mail = new PHPMailer(true);
        
try {
//Server settings
$mail->isSMTP(); //Send using SMTP
$mail->Host = 'mail.ns-easy.com'; //Set the SMTP server to send through
$mail->SMTPAuth = true; //Enable SMTP authentication
$mail->Username = 'NO_REPLY_MAPUTO@ns-easy.com'; //SMTP username
$mail->Password = '!mp]CsYrLjsd'; //SMTP password
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; //Enable implicit TLS encryption
$mail->Port = 465; //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
$mail->SMTPDebug = true;
//Recipients
$mail->setFrom('NO_REPLY_MAPUTO@ns-easy.com', 'NS-EASY');
$mail->addAddress($client->email, $client->name);
foreach ($ccAddresses as $ccAddress) {
    $mail->addCC(trim($ccAddress));
}
$mail->addCC('nslogisticsforwarding@gmail.com', 'OPERATIONS');
$mail->addReplyTo('maputo@nsforwarding.com', 'NSLOGIMAPUTO');
$mail->addAttachment(storage_path('app/' . $filePath), 'SHIPMENTS_REPORT_' . date('d_m_Y'). '_' . $client->name . '.pdf');
//Content
$mail->isHTML(true); //Set email format to HTML
$mail->Subject = 'Shipments Report '.date('d_m_Y').' For '.$client->name.' - NS Logistics & Forwarding LDA';
$mail->Body = '
<div style="width:100vw;font-family: "Arial", sans-serif; background-color: #f4f4f4; margin: 0; padding-top: 10px;">

        <div
            style="max-width: 600px; margin: 20px auto; padding: 20px; background-color: #ffffff; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
            <img src="https://mz.ns-easy.com/assets/images/ns_maputo_logo.png" style="width:13rem;">
            <h2 style="color: #333;">Shipments Report</h2>

            <p>Dear '.$client->id.' - '.$client->name.' ,</p>

            <p>Your Upcoming Shipments Report As Of '.date('d M Y').' Find Attached</p>

            <p style="margin-top: 20px; text-align: center; color: #888;">Thank you for choosing us!<br>Best
                regards,<br>NS Logistics & Forwarding LDA</p>

        </div>

    </div>';

$mail->send();
if (Storage::exists($filePath)) {
            Storage::delete($filePath);
        }

} catch (Exception $e) {
echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
            
            
            $client->notes = 'Sent Upcoming Report : ' . date('d M Y h:i a');
            $client->update();
            if($type=='single'){
                return redirect('/reports');
            }
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function report_upcoming_sendall(Request $request)
    {
        if (session('level') >= 1) {
            $clients = Client::whereHas('houses', function ($query) {
                $query->whereDate('eta', '>=', now()->toDateString());
            })->get();
            $clients = $clients->unique();
            foreach ($clients as $client) {
                $this->report_upcoming_send($request, $client->id);
            }
            return redirect('/reports');
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function profile(Request $request)
    {
        if (session('level') >= 1) {
            $id = $request->session()->get('userid');
            $user = User::find($id);
            return view('profile')->with(compact('user'));
        } else {
            $message = 'Unauthorised Call! You are not allowed perform this action.';
            return view('error')->with(compact('message'));
        }
    }
    public function updatePassword(Request $request)
    {
        if (session('level') >= 2) {
        $user = User::find($request->user_id);
        $user->password = $request->newPassword;
        $user->update();
        return redirect()->back()->with('success', 'Password updated successfully!');
    } else {
        $message = 'Unauthorised Call! You are not allowed perform this action.';
        return view('error')->with(compact('message'));
    }
    }
}
