<?php

namespace App\Http\Controllers\Web;

use App\Entities\City;
use App\Entities\Country;
use App\Entities\Follower;
use App\Entities\FollowerDist;
use App\Entities\State;
use App\Entities\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Session;

class FollowersController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function index(Request $request)
    {
        $query = Follower::query()->with(['Country', 'Governorate', 'City'])->where('buyed', 0);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('name')) {
            $query->where('fullname', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->filled('mobile')) {
            $query->where('mobile', 'LIKE', '%' . $request->mobile . '%');
        }
        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }
        if ($request->filled('governorate_id')) {
            $query->where('governorate_id', $request->governorate_id);
        }
        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        $filterKeys = ['date_from', 'date_to', 'name', 'mobile', 'country_id', 'governorate_id', 'city_id'];
        $data = $query->orderBy('created_at', 'desc')
            ->paginate(250)
            ->appends($request->only($filterKeys));

        $countries = Country::orderBy('name_en')->get(['id', 'name_en', 'name_ar']);
        $states = State::orderBy('id')->get(['id', 'name', 'name_en', 'country_id']);
        $cities = City::where(function ($q) {
            $q->where('country_id', 59)->orWhereNotNull('state_id');
        })->orderBy('name_en')->get(['id', 'name_en', 'name_ar', 'country_id', 'state_id']);
        $defaultCountryId = Country::where('name_en', 'LIKE', '%Egypt%')->orWhere('name_ar', 'LIKE', '%مصر%')->value('id') ?: 59;
        $defaultGovId = State::where('country_id', $defaultCountryId)->value('id') ?: 1;
        $defaultCityId = City::where('country_id', $defaultCountryId)->value('id') ?: 3934;

        return view('system.followers.index', compact(
            'data',
            'countries',
            'states',
            'cities',
            'defaultCountryId',
            'defaultGovId',
            'defaultCityId'
        ));
    }

    public function buyed(Request $request)
    {
        $query = Follower::query()
            ->with(['Owner', 'Country', 'Governorate', 'City', 'Dist'])
            ->where('buyed', 1);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('name')) {
            $query->where('fullname', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->filled('mobile')) {
            $query->where('mobile', 'LIKE', '%' . $request->mobile . '%');
        }
        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }
        if ($request->filled('governorate_id')) {
            $query->where('governorate_id', $request->governorate_id);
        }
        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }
        if ($request->filled('owner_ref')) {
            $query->whereHas('Owner', function ($q) use ($request) {
                $q->where('users.ref_id', $request->owner_ref);
            });
        }
        if ($request->filled('is_granted')) {
            if ((string) $request->is_granted === '1') {
                $query->whereHas('Dist', function ($q) {
                    $q->where('is_granted', 1);
                });
            } elseif ((string) $request->is_granted === '0') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('Dist')
                        ->orWhereHas('Dist', function ($d) {
                            $d->where(function ($x) {
                                $x->whereNull('is_granted')->orWhere('is_granted', 0);
                            });
                        });
                });
            }
        }

        $filterKeys = ['date_from', 'date_to', 'name', 'mobile', 'country_id', 'governorate_id', 'city_id', 'owner_ref', 'is_granted'];
        $data = $query->orderBy('created_at', 'desc')
            ->paginate(250)
            ->appends($request->only($filterKeys));

        $countries = Country::orderBy('name_en')->get(['id', 'name_en', 'name_ar']);
        $states = State::orderBy('id')->get(['id', 'name', 'name_en', 'country_id']);
        $cities = City::where(function ($q) {
            $q->where('country_id', 59)->orWhereNotNull('state_id');
        })->orderBy('name_en')->get(['id', 'name_en', 'name_ar', 'country_id', 'state_id']);

        return view('system.followers.buyed', compact('data', 'countries', 'states', 'cities'));
    }

    public function grantForm()
    {
        $this->authorizePermission('منح الفولورز');

        $availableCount = Follower::where('buyed', 0)->count();
        $countries = Country::orderBy('name_en')->get(['id', 'name_en', 'name_ar']);
        $states = State::orderBy('id')->get(['id', 'name', 'name_en', 'country_id']);
        $cities = City::where(function ($q) {
            $q->where('country_id', 59)->orWhereNotNull('state_id');
        })->orderBy('name_en')->get(['id', 'name_en', 'name_ar', 'country_id', 'state_id']);

        return view('system.followers.grant', compact('availableCount', 'countries', 'states', 'cities'));
    }

    public function grantStore(Request $request)
    {
        $this->authorizePermission('منح الفولورز');

        $this->validate($request, [
            'ref_id' => 'required|string',
            'count' => 'required|integer|min:1|max:500',
            'country_id' => 'nullable|integer|exists:countries,id',
            'governorate_id' => 'nullable|integer|exists:states,id',
            'city_id' => 'nullable|integer|exists:cities,id',
        ]);

        $user = User::where('ref_id', $request->ref_id)->first();
        if (!$user) {
            return back()->withErrors([__('lang.user_not_found')])->withInput();
        }

        $query = Follower::where('buyed', 0)->orderBy('created_at', 'ASC');
        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        } elseif ($request->filled('governorate_id')) {
            $query->where('governorate_id', $request->governorate_id);
        } elseif ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        $available = (clone $query)->count();
        if ($available < (int) $request->count) {
            return back()->withErrors([__('lang.followers_not_enough')])->withInput();
        }

        try {
            DB::transaction(function () use ($request, $user, $query) {
                $items = $query->limit((int) $request->count)->lockForUpdate()->get();
                foreach ($items as $item) {
                    FollowerDist::create([
                        'owner_id' => $user->id,
                        'follower_id' => $item->id,
                        'is_granted' => 1,
                        'granted_by' => Auth::id(),
                    ]);
                    $item->update(['buyed' => 1]);
                }
            });
        } catch (\Throwable $e) {
            return back()->withErrors([__('lang.error')])->withInput();
        }

        Session::flash('flash_message', __('lang.data_has_been_saved'));
        return redirect()->route('admin.followers.granted');
    }

    public function granted(Request $request)
    {
        $this->authorizePermission('تقرير الفولورز الممنوحة');

        $query = FollowerDist::query()
            ->with([
                'Follower.Country',
                'Follower.Governorate',
                'Follower.City',
                'Owner:id,fullname,ref_id',
                'GrantedBy:id,fullname,ref_id',
            ])
            ->where('is_granted', 1);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('owner_ref')) {
            $query->whereHas('Owner', function ($q) use ($request) {
                $q->where('ref_id', $request->owner_ref);
            });
        }
        if ($request->filled('name')) {
            $query->whereHas('Follower', function ($q) use ($request) {
                $q->where('fullname', 'LIKE', '%' . $request->name . '%');
            });
        }
        if ($request->filled('mobile')) {
            $query->whereHas('Follower', function ($q) use ($request) {
                $q->where('mobile', 'LIKE', '%' . $request->mobile . '%');
            });
        }

        $filterKeys = ['date_from', 'date_to', 'owner_ref', 'name', 'mobile'];
        $data = $query->orderBy('created_at', 'desc')
            ->paginate(250)
            ->appends($request->only($filterKeys));

        return view('system.followers.granted', compact('data'));
    }

    public function importForm()
    {
        return view('system.followers.import');
    }

    public function importSample()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="followers_sample.csv"',
        ];

        $callback = function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['name', 'mobile', 'age', 'country', 'city', 'fb']);
            fputcsv($out, ['Ahmed Ali', '01000000000', '30', 'Egypt', 'Cairo', 'https://facebook.com/example']);
            fputcsv($out, ['Sara Mohamed', '01111111111', '25', 'Egypt', 'Giza', '']);
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importStore(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|file|max:10240',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());

        if (!in_array($ext, ['csv', 'txt', 'xlsx'], true)) {
            return back()->withErrors([__('lang.followers_import_unsupported')])->withInput();
        }

        try {
            $rows = in_array($ext, ['csv', 'txt'], true)
                ? $this->parseCsv($file->getRealPath())
                : $this->parseSimpleXlsx($file->getRealPath());
        } catch (\Throwable $e) {
            return back()->withErrors([__('lang.followers_import_parse_error')]);
        }

        if (empty($rows)) {
            return back()->withErrors([__('lang.followers_import_empty')]);
        }

        $created = 0;
        $skipped = 0;
        $errors = [];

        foreach ($rows as $i => $rawRow) {
            $line = $i + 2;
            $row = $this->normalizeFollowerImportRow($rawRow);

            $name = $row['name'];
            $mobile = $row['mobile'];
            $age = $row['age'];
            $fb = $row['fb'];
            $countryId = $row['country_id'];
            $cityId = $row['city_id'];

            if ($countryId <= 0 && $row['country'] !== '') {
                $countryId = (int) Country::where(function ($q) use ($row) {
                    $q->where('name_en', 'LIKE', '%' . $row['country'] . '%')
                        ->orWhere('name_ar', 'LIKE', '%' . $row['country'] . '%');
                })->value('id');
            }
            if ($cityId <= 0 && $row['city'] !== '') {
                $cityQuery = City::where(function ($q) use ($row) {
                    $q->where('name_en', 'LIKE', '%' . $row['city'] . '%')
                        ->orWhere('name_ar', 'LIKE', '%' . $row['city'] . '%');
                });
                if ($countryId > 0) {
                    $cityQuery->where('country_id', $countryId);
                }
                $cityId = (int) $cityQuery->value('id');
            }

            if ($name === '' || $mobile === '' || $countryId <= 0 || $cityId <= 0) {
                $skipped++;
                $errors[] = __('lang.followers_import_row_invalid', ['line' => $line]);
                continue;
            }

            try {
                Follower::create([
                    'name' => $name,
                    'mobile' => $mobile,
                    'age' => $age,
                    'country_id' => $countryId,
                    'city_id' => $cityId,
                    'fb' => $fb !== '' ? $fb : null,
                    'buyed' => 0,
                ]);
                $created++;
            } catch (\Throwable $e) {
                $skipped++;
                $errors[] = __('lang.followers_import_row_invalid', ['line' => $line]);
            }
        }

        $msg = __('lang.followers_import_result', ['created' => $created, 'skipped' => $skipped]);
        Session::flash('flash_message', $msg);

        if (!empty($errors)) {
            return redirect()->route('admin.followers.index')->withErrors(array_slice($errors, 0, 20));
        }

        return redirect()->route('admin.followers.index');
    }

    protected function normalizeFollowerImportRow(array $row)
    {
        $mapped = [];
        foreach ($row as $key => $value) {
            $k = strtolower(trim((string) $key));
            $k = preg_replace('/\s+/', '_', $k);
            $mapped[$k] = is_string($value) ? trim($value) : $value;
        }

        $aliases = [
            'name' => ['name', 'fullname', 'full_name'],
            'mobile' => ['mobile', 'phone', 'tel', 'telephone'],
            'age' => ['age'],
            'country_id' => ['country_id', 'countryid'],
            'governorate_id' => ['governorate_id', 'governorateid', 'state_id', 'stateid', 'gov_id'],
            'city_id' => ['city_id', 'cityid'],
            'country' => ['country'],
            'governorate' => ['governorate', 'state', 'gov'],
            'city' => ['city'],
            'fb' => ['fb', 'facebook', 'facebook_url'],
        ];

        $out = [
            'name' => '',
            'mobile' => '',
            'age' => null,
            'country_id' => 0,
            'governorate_id' => 0,
            'city_id' => 0,
            'country' => '',
            'governorate' => '',
            'city' => '',
            'fb' => '',
        ];

        foreach ($aliases as $field => $keys) {
            foreach ($keys as $key) {
                if (array_key_exists($key, $mapped) && $mapped[$key] !== '' && $mapped[$key] !== null) {
                    $out[$field] = $mapped[$key];
                    break;
                }
            }
        }

        $out['name'] = trim((string) $out['name']);
        $out['mobile'] = preg_replace('/\s+/', '', (string) $out['mobile']);
        $out['fb'] = trim((string) $out['fb']);
        $out['country'] = trim((string) $out['country']);
        $out['governorate'] = trim((string) $out['governorate']);
        $out['city'] = trim((string) $out['city']);
        $out['country_id'] = (int) $out['country_id'];
        $out['governorate_id'] = (int) $out['governorate_id'];
        $out['city_id'] = (int) $out['city_id'];
        $out['age'] = ($out['age'] !== '' && $out['age'] !== null) ? (int) $out['age'] : null;

        return $out;
    }
    public function delete($id)
    {
        $item = Follower::findOrFail($id);
        if ((int) $item->buyed !== 0) {
            return back()->withErrors([__('lang.error')]);
        }
        $item->delete();
        Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'fullname' => 'required|string|max:255',
            'mobile' => 'required|string|max:30',
            'age' => 'nullable|integer|min:0|max:120',
            'country_id' => 'required|integer|exists:countries,id',
            'governorate_id' => 'nullable|integer',
            'city_id' => 'required|integer|exists:cities,id',
            'fb' => 'nullable|url|max:255',
        ]);

        $governorateId = $request->governorate_id;
        $cityId = $request->city_id;

        if ((int)$request->country_id !== 59) {
            $country = Country::find($request->country_id);
            $state = State::where('country_id', $request->country_id)->first();
            if (!$state && $country) {
                $state = State::create([
                    'country_id' => $country->id,
                    'name' => $country->name_ar ?: ($country->name_en ?: 'دولة'),
                    'name_en' => $country->name_en ?: ($country->name_ar ?: 'Country'),
                ]);
            }
            if ($state) {
                $governorateId = $state->id;
            }
        } else {
            if (!$governorateId && $cityId) {
                $cityObj = City::find($cityId);
                $governorateId = $cityObj ? ($cityObj->state_id ?: 1) : 1;
            }
        }

        try {
            Follower::create([
                'fullname' => $request->fullname,
                'mobile' => $request->mobile,
                'age' => $request->age,
                'country_id' => $request->country_id,
                'governorate_id' => $governorateId,
                'city_id' => $cityId,
                'fb' => $request->fb,
                'buyed' => 0,
            ]);
            return back()->with('success', __('lang.data_has_been_saved'));
        } catch (\Throwable $e) {
            return back()->withErrors([__('lang.error')])->withInput();
        }
    }

    protected function authorizePermission($permission)
    {
        if (!Auth::user()->can($permission)) {
            abort(403);
        }
    }

    protected function parseCsv($path)
    {
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return [];
        }

        $header = null;
        $rows = [];
        while (($data = fgetcsv($handle)) !== false) {
            if ($header === null) {
                $header = array_map(function ($h) {
                    $h = strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h)));
                    return preg_replace('/\s+/', '_', $h);
                }, $data);
                continue;
            }
            if (count(array_filter($data, function ($v) {
                return trim((string) $v) !== '';
            })) === 0) {
                continue;
            }
            $row = [];
            foreach ($header as $i => $key) {
                $row[$key] = isset($data[$i]) ? trim((string) $data[$i]) : '';
            }
            $rows[] = $row;
        }
        fclose($handle);
        return $rows;
    }

    /**
     * Minimal XLSX reader for first sheet (shared strings + inline values).
     */
    protected function parseSimpleXlsx($path)
    {
        if (!class_exists('ZipArchive')) {
            throw new \RuntimeException('ZipArchive required');
        }

        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            throw new \RuntimeException('Cannot open xlsx');
        }

        $shared = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml) {
            $sx = @simplexml_load_string($sharedXml);
            if ($sx) {
                foreach ($sx->si as $si) {
                    if (isset($si->t)) {
                        $shared[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) $r->t;
                        }
                        $shared[] = $text;
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if (!$sheetXml) {
            throw new \RuntimeException('No sheet1');
        }

        $sheet = @simplexml_load_string($sheetXml);
        if (!$sheet) {
            throw new \RuntimeException('Invalid sheet');
        }

        $matrix = [];
        foreach ($sheet->sheetData->row as $row) {
            $rIndex = (int) $row['r'];
            foreach ($row->c as $c) {
                $ref = (string) $c['r'];
                preg_match('/([A-Z]+)/', $ref, $m);
                $col = $this->colToIndex($m[1]);
                $type = (string) $c['t'];
                $val = '';
                if ($type === 'inlineStr' && isset($c->is->t)) {
                    $val = (string) $c->is->t;
                } elseif (isset($c->v)) {
                    $val = (string) $c->v;
                    if ($type === 's') {
                        $val = $shared[(int) $val] ?? '';
                    }
                }
                $matrix[$rIndex][$col] = trim($val);
            }
        }

        if (empty($matrix)) {
            return [];
        }

        $firstKey = null;
        foreach ($matrix as $k => $_) {
            $firstKey = $k;
            break;
        }
        if ($firstKey === null) {
            return [];
        }
        $headerRow = $matrix[$firstKey];
        ksort($headerRow);
        $headers = [];
        foreach ($headerRow as $col => $name) {
            $headers[$col] = preg_replace('/\s+/', '_', strtolower(trim((string) $name)));
        }

        $rows = [];
        foreach ($matrix as $rIndex => $cols) {
            if ($rIndex === $firstKey) {
                continue;
            }
            $row = [];
            foreach ($headers as $col => $key) {
                if ($key === '') {
                    continue;
                }
                $row[$key] = isset($cols[$col]) ? trim((string) $cols[$col]) : '';
            }
            if (count(array_filter($row)) === 0) {
                continue;
            }
            $rows[] = $row;
        }

        return $rows;
    }

    protected function colToIndex($col)
    {
        $col = strtoupper($col);
        $n = 0;
        for ($i = 0; $i < strlen($col); $i++) {
            $n = $n * 26 + (ord($col[$i]) - 64);
        }
        return $n;
    }
}
