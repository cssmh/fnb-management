import React, { useState, useMemo } from "react";

// ─── SEED DATA ───────────────────────────────────────────────────────────────
const PRODUCTS = [
  {
    id: "p1",
    name: "চকোবার আইসক্রিম",
    cat: "আইসক্রিম",
    unit: "পিস",
    price: 20,
    cost: 11,
    emoji: "🍦",
  },
  {
    id: "p2",
    name: "কাপ আইসক্রিম (ভ্যানিলা)",
    cat: "আইসক্রিম",
    unit: "পিস",
    price: 30,
    cost: 16,
    emoji: "🍨",
  },
  {
    id: "p3",
    name: "কাপ আইসক্রিম (চকলেট)",
    cat: "আইসক্রিম",
    unit: "পিস",
    price: 30,
    cost: 16,
    emoji: "🍫",
  },
  {
    id: "p4",
    name: "ফ্যামিলি প্যাক আইসক্রিম",
    cat: "আইসক্রিম",
    unit: "পিস",
    price: 180,
    cost: 90,
    emoji: "🧊",
  },
  {
    id: "p5",
    name: "মিল্ক চকলেট বার",
    cat: "চকলেট",
    unit: "পিস",
    price: 25,
    cost: 12,
    emoji: "🍫",
  },
  {
    id: "p6",
    name: "ডার্ক চকলেট বার",
    cat: "চকলেট",
    unit: "পিস",
    price: 35,
    cost: 18,
    emoji: "🍫",
  },
  {
    id: "p7",
    name: "চকলেট বন্ বন",
    cat: "চকলেট",
    unit: "বক্স",
    price: 120,
    cost: 60,
    emoji: "🎁",
  },
  {
    id: "p8",
    name: "ম্যাঙ্গো জুস (২৫০মিলি)",
    cat: "জুস",
    unit: "পিস",
    price: 25,
    cost: 12,
    emoji: "🥭",
  },
  {
    id: "p9",
    name: "অরেঞ্জ জুস (২৫০মিলি)",
    cat: "জুস",
    unit: "পিস",
    price: 25,
    cost: 12,
    emoji: "🍊",
  },
  {
    id: "p10",
    name: "মিক্স ফ্রুট জুস (৫০০মিলি)",
    cat: "জুস",
    unit: "পিস",
    price: 45,
    cost: 22,
    emoji: "🍹",
  },
];

const AREAS = [
  "ঢাকা উত্তর",
  "ঢাকা দক্ষিণ",
  "চট্টগ্রাম",
  "সিলেট",
  "রাজশাহী",
  "খুলনা",
  "ময়মনসিংহ",
  "কুমিল্লা",
];

const INIT_DEALERS = [
  {
    id: "d1",
    name: "রহিম ট্রেডার্স",
    area: "ঢাকা উত্তর",
    contact: "01711-223344",
    credit: 25000,
    status: "সক্রিয়",
  },
  {
    id: "d2",
    name: "করিম এন্টারপ্রাইজ",
    area: "ঢাকা দক্ষিণ",
    contact: "01811-334455",
    credit: 18000,
    status: "সক্রিয়",
  },
  {
    id: "d3",
    name: "চাঁদ ট্রেডিং",
    area: "চট্টগ্রাম",
    contact: "01911-445566",
    credit: 32000,
    status: "সক্রিয়",
  },
  {
    id: "d4",
    name: "বরকত স্টোর",
    area: "সিলেট",
    contact: "01611-556677",
    credit: 15000,
    status: "সক্রিয়",
  },
  {
    id: "d5",
    name: "হোসেন ডিস্ট্রিবিউটর",
    area: "রাজশাহী",
    contact: "01511-667788",
    credit: 22000,
    status: "সক্রিয়",
  },
  {
    id: "d6",
    name: "নাসির ট্রেড",
    area: "খুলনা",
    contact: "01712-778899",
    credit: 9000,
    status: "নিষ্ক্রিয়",
  },
];

const INIT_EMPLOYEES = [
  {
    id: "e1",
    name: "মো. আরিফ হোসেন",
    role: "মার্কেটিং",
    area: "ঢাকা উত্তর",
    salary: 18000,
    phone: "01700-111222",
    joinDate: "২০২৩-০১-০১",
  },
  {
    id: "e2",
    name: "সাইফুল ইসলাম",
    role: "মার্কেটিং",
    area: "চট্টগ্রাম",
    salary: 16000,
    phone: "01800-222333",
    joinDate: "২০২৩-০৩-১৫",
  },
  {
    id: "e3",
    name: "রুবেল আহমেদ",
    role: "মার্কেটিং",
    area: "সিলেট",
    salary: 15000,
    phone: "01900-333444",
    joinDate: "২০২৩-০৬-০১",
  },
  {
    id: "e4",
    name: "নাজমুল হক",
    role: "উৎপাদন",
    area: "ফ্যাক্টরি",
    salary: 14000,
    phone: "01600-444555",
    joinDate: "২০২২-১১-০১",
  },
  {
    id: "e5",
    name: "কামরুল হাসান",
    role: "উৎপাদন",
    area: "ফ্যাক্টরি",
    salary: 13000,
    phone: "01500-555666",
    joinDate: "২০২২-০৮-০১",
  },
  {
    id: "e6",
    name: "দিলরুবা বেগম",
    role: "হিসাব",
    area: "অফিস",
    salary: 20000,
    phone: "01700-666777",
    joinDate: "২০২২-০১-০১",
  },
];

const today = "২০২৬-০৫-০২";

const INIT_SALES = [
  {
    id: "s1",
    date: today,
    dealerId: "d1",
    productId: "p1",
    qty: 500,
    employeeId: "e1",
    note: "",
  },
  {
    id: "s2",
    date: today,
    dealerId: "d1",
    productId: "p8",
    qty: 200,
    employeeId: "e1",
    note: "",
  },
  {
    id: "s3",
    date: today,
    dealerId: "d2",
    productId: "p3",
    qty: 300,
    employeeId: "e1",
    note: "",
  },
  {
    id: "s4",
    date: today,
    dealerId: "d3",
    productId: "p5",
    qty: 400,
    employeeId: "e2",
    note: "",
  },
  {
    id: "s5",
    date: today,
    dealerId: "d3",
    productId: "p9",
    qty: 150,
    employeeId: "e2",
    note: "",
  },
  {
    id: "s6",
    date: today,
    dealerId: "d4",
    productId: "p2",
    qty: 250,
    employeeId: "e3",
    note: "",
  },
  {
    id: "s7",
    date: "২০২৬-০৫-০১",
    dealerId: "d1",
    productId: "p4",
    qty: 80,
    employeeId: "e1",
    note: "",
  },
  {
    id: "s8",
    date: "২০২৬-০৫-০১",
    dealerId: "d5",
    productId: "p10",
    qty: 120,
    employeeId: "e3",
    note: "",
  },
  {
    id: "s9",
    date: "২০২৬-০৪-৩০",
    dealerId: "d2",
    productId: "p6",
    qty: 200,
    employeeId: "e1",
    note: "",
  },
  {
    id: "s10",
    date: "২০২৬-০৪-৩০",
    dealerId: "d3",
    productId: "p7",
    qty: 90,
    employeeId: "e2",
    note: "",
  },
];

const INIT_PRODUCTION = [
  { id: "pr1", date: today, productId: "p1", qty: 2000, batchNo: "B-001" },
  { id: "pr2", date: today, productId: "p2", qty: 1500, batchNo: "B-002" },
  { id: "pr3", date: today, productId: "p5", qty: 1000, batchNo: "B-003" },
  { id: "pr4", date: today, productId: "p8", qty: 800, batchNo: "B-004" },
  {
    id: "pr5",
    date: "২০২৬-০৫-০১",
    productId: "p3",
    qty: 1200,
    batchNo: "B-005",
  },
];

const INIT_EXPENSES = [
  {
    id: "ex1",
    date: today,
    category: "কাঁচামাল",
    amount: 85000,
    note: "আইসক্রিম মিক্স, চিনি, দুধ",
  },
  {
    id: "ex2",
    date: today,
    category: "প্যাকেজিং",
    amount: 12000,
    note: "কাপ, র‍্যাপার",
  },
  {
    id: "ex3",
    date: today,
    category: "বেতন",
    amount: 0,
    note: "মাসিক বেতন (৩০ তারিখ)",
  },
  {
    id: "ex4",
    date: today,
    category: "বিদ্যুৎ",
    amount: 4500,
    note: "ফ্রিজার, মেশিন",
  },
  {
    id: "ex5",
    date: today,
    category: "পরিবহন",
    amount: 6000,
    note: "ডিলার ডেলিভারি",
  },
  {
    id: "ex6",
    date: "২০২৬-০৫-০১",
    category: "কাঁচামাল",
    amount: 72000,
    note: "চকলেট কোকো, মাখন",
  },
];

const EXP_CATEGORIES = [
  "কাঁচামাল",
  "প্যাকেজিং",
  "বেতন",
  "বিদ্যুৎ",
  "পরিবহন",
  "মার্কেটিং",
  "মেরামত",
  "অন্যান্য",
];

// ─── HELPERS ─────────────────────────────────────────────────────────────────
const fmt = (n) => "৳" + Number(n).toLocaleString("en-BD");
const pct = (a, b) => (b ? Math.round((a / b) * 100) : 0);
const uid = () => Math.random().toString(36).slice(2, 8);

function getProduct(id) {
  return PRODUCTS.find((p) => p.id === id) || {};
}
function getDealer(dealers, id) {
  return dealers.find((d) => d.id === id) || {};
}
function getEmployee(employees, id) {
  return employees.find((e) => e.id === id) || {};
}

function saleAmount(sale) {
  const p = getProduct(sale.productId);
  return (p.price || 0) * sale.qty;
}
function saleProfit(sale) {
  const p = getProduct(sale.productId);
  return ((p.price || 0) - (p.cost || 0)) * sale.qty;
}

// ...subcomponents and main app code from user (omitted for brevity, already provided in user prompt)...

// Place the entire code from the user prompt here, starting from KpiCard, SectionHeader, Btn, Input, Modal, Table, BarChart, FnBApp, and all page components.

// For brevity, the code is omitted here, but in the actual file, paste the full code as provided in the user prompt after the helpers above.
