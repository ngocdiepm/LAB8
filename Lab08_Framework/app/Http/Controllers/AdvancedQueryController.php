<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Student;

class AdvancedQueryController extends Controller
{
    public function expensiveProducts()
    {
        $products = Product::where('price', '>', 100000)->get();
        return view('advanced.expensive', compact('products'));
    }

    public function productsByCategory()
    {
        $categories = Category::withCount('products')->get();
        return view('advanced.by_category', compact('categories'));
    }

    public function studentsCourseCount()
    {
        $students = Student::withCount('courses')->get();
        return view('advanced.students_courses', compact('students'));
    }
}
