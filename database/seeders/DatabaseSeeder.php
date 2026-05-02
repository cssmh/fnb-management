<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Product;
use App\Models\Dealer;
use App\Models\Employee;
use App\Models\Sale;
use App\Models\Production;
use App\Models\Expense;
use App\Models\ExpenseCategory;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ["name" => "চকোবার আইসক্রিম", "cat" => "আইসক্রিম", "unit" => "পিস", "price" => 20, "cost" => 11, "emoji" => "🍦"],
            ["name" => "কাপ আইসক্রিম (ভ্যানিলা)", "cat" => "আইসক্রিম", "unit" => "পিস", "price" => 30, "cost" => 16, "emoji" => "🍨"],
            ["name" => "কাপ আইসক্রিম (চকলেট)", "cat" => "আইসক্রিম", "unit" => "পিস", "price" => 30, "cost" => 16, "emoji" => "🍫"],
            ["name" => "ফ্যামিলি প্যাক আইসক্রিম", "cat" => "আইসক্রিম", "unit" => "পিস", "price" => 180, "cost" => 90, "emoji" => "🧊"],
            ["name" => "মিল্ক চকলেট বার", "cat" => "চকলেট", "unit" => "পিস", "price" => 25, "cost" => 12, "emoji" => "🍫"],
            ["name" => "ডার্ক চকলেট বার", "cat" => "চকলেট", "unit" => "পিস", "price" => 35, "cost" => 18, "emoji" => "🍫"],
            ["name" => "চকলেট বন্ বন", "cat" => "চকলেট", "unit" => "বক্স", "price" => 120, "cost" => 60, "emoji" => "🎁"],
            ["name" => "ম্যাঙ্গো জুস (২৫০মিলি)", "cat" => "জুস", "unit" => "পিস", "price" => 25, "cost" => 12, "emoji" => "🥭"],
            ["name" => "অরেঞ্জ জুস (২৫০মিলি)", "cat" => "জুস", "unit" => "পিস", "price" => 25, "cost" => 12, "emoji" => "🍊"],
            ["name" => "মিক্স ফ্রুট জুস (৫০০মিলি)", "cat" => "জুস", "unit" => "পিস", "price" => 45, "cost" => 22, "emoji" => "🍹"],
        ];
        foreach ($products as $p) { Product::create($p); }

        $dealers = [
            ["name" => "রহিম ট্রেডার্স", "area" => "ঢাকা উত্তর", "contact" => "01711-223344", "credit" => 25000, "status" => "সক্রিয়"],
            ["name" => "করিম এন্টারপ্রাইজ", "area" => "ঢাকা দক্ষিণ", "contact" => "01811-334455", "credit" => 18000, "status" => "সক্রিয়"],
            ["name" => "চাঁদ ট্রেডিং", "area" => "চট্টগ্রাম", "contact" => "01911-445566", "credit" => 32000, "status" => "সক্রিয়"],
            ["name" => "বরকত স্টোর", "area" => "সিলেট", "contact" => "01611-556677", "credit" => 15000, "status" => "সক্রিয়"],
            ["name" => "হোসেন ডিস্ট্রিবিউটর", "area" => "রাজশাহী", "contact" => "01511-667788", "credit" => 22000, "status" => "সক্রিয়"],
            ["name" => "নাসির ট্রেড", "area" => "খুলনা", "contact" => "01712-778899", "credit" => 9000, "status" => "নিষ্ক্রিয়"],
        ];
        foreach ($dealers as $d) { Dealer::create($d); }

        $employees = [
            ["name" => "মো. আরিফ হোসেন", "username" => "arif", "email" => "arif@fnb.com", "password" => Hash::make('password123'), "role" => "মার্কেটিং", "area" => "ঢাকা উত্তর", "salary" => 18000, "phone" => "01700-111222", "join_date" => "2023-01-01"],
            ["name" => "সাইফুল ইসলাম", "username" => "saiful", "email" => "saiful@fnb.com", "password" => Hash::make('password123'), "role" => "মার্কেটিং", "area" => "চট্টগ্রাম", "salary" => 16000, "phone" => "01800-222333", "join_date" => "2023-03-15"],
            ["name" => "রুবেল আহমেদ", "username" => "rubel", "email" => "rubel@fnb.com", "password" => Hash::make('password123'), "role" => "মার্কেটিং", "area" => "সিলেট", "salary" => 15000, "phone" => "01900-333444", "join_date" => "2023-06-01"],
            ["name" => "নাজমুল হক", "username" => "najmul", "email" => "najmul@fnb.com", "password" => Hash::make('password123'), "role" => "উৎপাদন", "area" => "ফ্যাক্টরি", "salary" => 14000, "phone" => "01600-444555", "join_date" => "2022-11-01"],
            ["name" => "কামরুল হাসান", "username" => "kamrul", "email" => "kamrul@fnb.com", "password" => Hash::make('password123'), "role" => "উৎপাদন", "area" => "ফ্যাক্টরি", "salary" => 13000, "phone" => "01500-555666", "join_date" => "2022-08-01"],
            ["name" => "দিলরুবা বেগম", "username" => "admin", "email" => "admin@fnb.com", "password" => Hash::make('password123'), "role" => "হিসাব", "area" => "অফিস", "salary" => 20000, "phone" => "01700-666777", "join_date" => "2022-01-01"],
        ];
        foreach ($employees as $e) { Employee::create($e); }

        $today = "2026-05-02";

        $sales = [
            ["date" => $today, "dealer_id" => 1, "product_id" => 1, "qty" => 500, "employee_id" => 1, "note" => ""],
            ["date" => $today, "dealer_id" => 1, "product_id" => 8, "qty" => 200, "employee_id" => 1, "note" => ""],
            ["date" => $today, "dealer_id" => 2, "product_id" => 3, "qty" => 300, "employee_id" => 1, "note" => ""],
            ["date" => $today, "dealer_id" => 3, "product_id" => 5, "qty" => 400, "employee_id" => 2, "note" => ""],
            ["date" => $today, "dealer_id" => 3, "product_id" => 9, "qty" => 150, "employee_id" => 2, "note" => ""],
            ["date" => $today, "dealer_id" => 4, "product_id" => 2, "qty" => 250, "employee_id" => 3, "note" => ""],
            ["date" => "2026-05-01", "dealer_id" => 1, "product_id" => 4, "qty" => 80, "employee_id" => 1, "note" => ""],
            ["date" => "2026-05-01", "dealer_id" => 5, "product_id" => 10, "qty" => 120, "employee_id" => 3, "note" => ""],
            ["date" => "2026-04-30", "dealer_id" => 2, "product_id" => 6, "qty" => 200, "employee_id" => 1, "note" => ""],
            ["date" => "2026-04-30", "dealer_id" => 3, "product_id" => 7, "qty" => 90, "employee_id" => 2, "note" => ""],
        ];
        foreach ($sales as $s) { Sale::create($s); }

        $productions = [
            ["date" => $today, "product_id" => 1, "qty" => 2000, "batch_no" => "B-001"],
            ["date" => $today, "product_id" => 2, "qty" => 1500, "batch_no" => "B-002"],
            ["date" => $today, "product_id" => 5, "qty" => 1000, "batch_no" => "B-003"],
            ["date" => $today, "product_id" => 8, "qty" => 800, "batch_no" => "B-004"],
            ["date" => "2026-05-01", "product_id" => 3, "qty" => 1200, "batch_no" => "B-005"],
        ];
        foreach ($productions as $pr) { Production::create($pr); }

        $expenses = [
            ["date" => $today, "category" => "কাঁচামাল", "amount" => 85000, "note" => "আইসক্রিম মিক্স, চিনি, দুধ"],
            ["date" => $today, "category" => "প্যাকেজিং", "amount" => 12000, "note" => "কাপ, র্যাপার"],
            ["date" => $today, "category" => "বেতন", "amount" => 0, "note" => "মাসিক বেতন (৩০ তারিখ)"],
            ["date" => $today, "category" => "বিদ্যুৎ", "amount" => 4500, "note" => "ফ্রিজার, মেশিন"],
            ["date" => $today, "category" => "পরিবহন", "amount" => 6000, "note" => "ডিলার ডেলিভারি"],
            ["date" => "2026-05-01", "category" => "কাঁচামাল", "amount" => 72000, "note" => "চকলেট কোকো, মাখন"],
        ];
        foreach ($expenses as $ex) { Expense::create($ex); }
        
        $expenseCategories = [
            ["name" => "কাঁচামাল"],
            ["name" => "প্যাকেজিং"],
            ["name" => "বেতন"],
            ["name" => "বিদ্যুৎ"],
            ["name" => "পরিবহন"],
        ];
        foreach ($expenseCategories as $ec) { ExpenseCategory::create($ec); }
    }
}
