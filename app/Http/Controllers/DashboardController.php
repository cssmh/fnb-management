<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Dealer;
use App\Models\Employee;
use App\Models\Sale;
use App\Models\Production;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    private $today = '2026-05-02';

    public function index()
    {
        $today = $this->today;

        $sales = Sale::with(['product', 'dealer', 'employee'])->get();
        $expenses = Expense::all();
        $production = Production::all();
        $dealers = Dealer::all();
        
        $todaySales = $sales->where('date', $today);
        $todayRevenue = $todaySales->sum(function($s) { return $s->qty * ($s->product->price ?? 0); });
        $todayProfit = $todaySales->sum(function($s) { return $s->qty * (($s->product->price ?? 0) - ($s->product->cost ?? 0)); });
        $todayExpense = $expenses->where('date', $today)->sum('amount');
        $todayProduction = $production->where('date', $today)->sum('qty');
        
        $totalRevenue = $sales->sum(function($s) { return $s->qty * ($s->product->price ?? 0); });
        $totalExpense = $expenses->sum('amount');
        $activeDealers = $dealers->where('status', 'সক্রিয়')->count();
        $netProfit = $todayRevenue - $todayExpense;

        $products = Product::all();
        $productSales = $products->map(function($p) use ($todaySales) {
            $s = $todaySales->where('product_id', $p->id);
            return [
                'name' => mb_strlen($p->name) > 12 ? mb_substr($p->name, 0, 12) . "…" : $p->name,
                'qty' => $s->sum('qty'),
                'emoji' => $p->emoji
            ];
        })->filter(fn($p) => $p['qty'] > 0)->values();

        $areas = $dealers->pluck('area')->unique()->values()->all();
        $areaSales = collect($areas)->map(function($area) use ($dealers, $sales) {
            $areaDealers = $dealers->where('area', $area)->pluck('id')->toArray();
            $rev = $sales->whereIn('dealer_id', $areaDealers)->sum(function($s) { return $s->qty * ($s->product->price ?? 0); });
            return [
                'name' => str_replace("ঢাকা ", "ঢাকা\n", $area),
                'rev' => $rev
            ];
        })->filter(fn($a) => $a['rev'] > 0)->values();

        return view('dashboard', compact(
            'today', 'todayRevenue', 'todayProfit', 'todayExpense', 'todayProduction', 
            'todaySales', 'totalRevenue', 'totalExpense', 'activeDealers', 'netProfit',
            'productSales', 'areaSales'
        ));
    }

    public function production(Request $request)
    {
        $dateFilter = $request->input('dateFilter');
        $query = Production::with('product');
        if ($dateFilter) {
            $query->where('date', $dateFilter);
        }
        $production = $query->orderBy('id', 'desc')->get();
        $allProduction = Production::with('product')->get();
        $products = Product::all();

        $categories = $products->pluck('cat')->unique()->values()->all();
        $catTotals = collect($categories)->map(function($cat) use ($allProduction, $dateFilter) {
            $filtered = $allProduction;
            if ($dateFilter) {
                $filtered = $allProduction->where('date', $dateFilter);
            }
            $total = $filtered->filter(fn($p) => $p->product->cat === $cat)->sum('qty');
            return ['cat' => $cat, 'total' => $total];
        });

        return view('production', compact('production', 'dateFilter', 'catTotals', 'products'));
    }

    public function sales(Request $request)
    {
        $dateFilter = $request->input('dateFilter');
        $query = Sale::with(['product', 'dealer', 'employee']);
        if ($dateFilter) {
            $query->where('date', $dateFilter);
        }
        $sales = $query->orderBy('id', 'desc')->get();
        
        $totRev = $sales->sum(function($s) { return $s->qty * ($s->product->price ?? 0); });
        $totProfit = $sales->sum(function($s) { return $s->qty * (($s->product->price ?? 0) - ($s->product->cost ?? 0)); });

        $products = Product::all();
        $dealers = Dealer::all();
        $employees = Employee::where('role', 'মার্কেটিং')->get();

        return view('sales', compact('sales', 'dateFilter', 'totRev', 'totProfit', 'products', 'dealers', 'employees'));
    }

    public function dealers()
    {
        $dealers = Dealer::all();
        $sales = Sale::with('product')->get();
        
        $dealersWithStats = $dealers->map(function($d) use ($sales) {
            $ds = $sales->where('dealer_id', $d->id);
            $d->totalRev = $ds->sum(function($s) { return $s->qty * ($s->product->price ?? 0); });
            $d->totalQty = $ds->sum('qty');
            $d->orders = $ds->count();
            return $d;
        })->sortByDesc('totalRev')->values();

        $areas = $dealers->pluck('area')->unique()->values()->all();
        return view('dealers', compact('dealers', 'dealersWithStats', 'areas'));
    }

    public function employees()
    {
        $employees = Employee::all();
        $sales = Sale::with('product')->get();

        $empWithStats = $employees->map(function($e) use ($sales) {
            $es = $sales->where('employee_id', $e->id);
            $e->totalRev = $es->sum(function($s) { return $s->qty * ($s->product->price ?? 0); });
            $e->totalOrders = $es->count();
            return $e;
        })->sortByDesc('totalRev')->values();

        $marketingEmps = $empWithStats->where('role', 'মার্কেটিং')->values();
        $areas = $employees->pluck('area')->unique()->values()->all();

        return view('employees', compact('employees', 'empWithStats', 'marketingEmps', 'areas'));
    }

    public function expenses(Request $request)
    {
        $dateFilter = $request->input('dateFilter');
        $query = Expense::query();
        if ($dateFilter) {
            $query->where('date', $dateFilter);
        }
        $expenses = $query->orderBy('id', 'desc')->get();
        $total = $expenses->sum('amount');

        $categories = ExpenseCategory::pluck('name')->toArray();
        $catTotals = collect($categories)->map(function($cat) use ($expenses) {
            return [
                'cat' => $cat,
                'amount' => $expenses->where('category', $cat)->sum('amount')
            ];
        })->filter(fn($c) => $c['amount'] > 0)->sortByDesc('amount')->values();

        return view('expenses', compact('expenses', 'total', 'catTotals', 'dateFilter', 'categories'));
    }

    public function reports(Request $request)
    {
        $reportType = $request->input('type', 'product');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $salesQuery = Sale::with(['product', 'dealer', 'employee']);
        $expensesQuery = Expense::query();
        $productionQuery = Production::query();

        if ($startDate && $endDate) {
            $salesQuery->whereBetween('date', [$startDate, $endDate]);
            $expensesQuery->whereBetween('date', [$startDate, $endDate]);
            $productionQuery->whereBetween('date', [$startDate, $endDate]);
        } elseif ($startDate) {
            $salesQuery->where('date', '>=', $startDate);
            $expensesQuery->where('date', '>=', $startDate);
            $productionQuery->where('date', '>=', $startDate);
        } elseif ($endDate) {
            $salesQuery->where('date', '<=', $endDate);
            $expensesQuery->where('date', '<=', $endDate);
            $productionQuery->where('date', '<=', $endDate);
        }

        $sales = $salesQuery->get();
        $expenses = $expensesQuery->get();
        $production = $productionQuery->get();
        
        $dealers = Dealer::all();
        $employees = Employee::all();
        $products = Product::all();

        $totalRev = $sales->sum(function($s) { return $s->qty * ($s->product->price ?? 0); });
        $totalProfit = $sales->sum(function($s) { return $s->qty * (($s->product->price ?? 0) - ($s->product->cost ?? 0)); });
        $totalExp = $expenses->sum('amount');
        $totalProd = $production->sum('qty');

        return view('reports', compact(
            'reportType', 'sales', 'expenses', 'production', 'dealers', 'employees', 'products',
            'totalRev', 'totalProfit', 'totalExp', 'totalProd', 'startDate', 'endDate'
        ));
    }

    public function storeProduction(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|numeric|min:1',
            'batch_no' => 'nullable|string'
        ]);
        Production::create($request->all());
        return redirect()->route('production');
    }

    public function storeSale(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'product_id' => 'required|exists:products,id',
            'dealer_id' => 'required|exists:dealers,id',
            'qty' => 'required|numeric|min:1',
            'employee_id' => 'nullable|exists:employees,id',
            'note' => 'nullable|string'
        ]);
        Sale::create($request->all());
        return redirect()->route('sales');
    }

    public function storeDealer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'credit' => 'nullable|numeric|min:0',
            'status' => 'required|in:সক্রিয়,নিষ্ক্রিয়'
        ]);
        Dealer::create($request->all());
        return redirect()->route('dealers');
    }

    public function storeEmployee(Request $request)
    {
        if (!in_array(Auth::user()->role ?? '', ['admin', 'manager', 'ম্যানেজমেন্ট', 'হিসাব'])) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:employees,email',
            'username' => 'nullable|string|unique:employees,username|max:255',
            'password' => 'nullable|string|min:6',
            'role' => 'required|string|max:255',
            'area' => 'nullable|string|max:255',
            'salary' => 'required|numeric|min:0',
            'phone' => 'nullable|string|max:255',
            'join_date' => 'nullable|date'
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        Employee::create($validated);
        return redirect()->route('employees');
    }

    public function storeExpense(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'note' => 'nullable|string'
        ]);
        Expense::create($request->all());
        return redirect()->route('expenses');
    }

    public function expenseCategories()
    {
        $categories = ExpenseCategory::all();
        return view('expense_categories', compact('categories'));
    }

    public function storeExpenseCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name',
        ]);
        ExpenseCategory::create($request->all());
        return redirect()->route('expense.categories');
    }

    public function products()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cat' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'emoji' => 'nullable|string|max:10'
        ]);
        Product::create($request->all());
        return redirect()->route('products');
    }
}
