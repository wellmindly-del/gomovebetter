<?php

namespace App\Http\Controllers;
use App\Traits\Country_state_city;
use App\Traits\ApiResponseTrait;
use App\Models\User;
use App\Models\NewsletterSubscriber;
use App\Models\SiteInfo;
use Illuminate\Support\Facades\Auth;
use App\Models\College;
use App\Models\TherapistDetails;
use App\Models\TherapistAvailability;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use App\Events\UserRegistered;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mail\RegistrationOtpMail;
use App\Traits\ServiceTrait;
use App\Models\UniversityRequest;
 

class MainController extends Controller
{
	use Country_state_city,ApiResponseTrait,ServiceTrait;
	
	
    public function index(Request $Req){
		
		    $previewTherapists = \App\Models\TherapistServices::with('therapist')
        ->get()
        ->unique('therapist_id')
        ->take(4);
 
    $totalTherapists = \App\Models\TherapistServices::distinct('therapist_id')->count('therapist_id');
	
	$Therapists = \App\Models\TherapistDetails::where('status', 1)->count('user_id');
	
	
        return view('index', compact('previewTherapists', 'totalTherapists','Therapists'));
    }
	
	
	public function newindex(Request $Req){
			
		$siteInfo =SiteInfo :: pluck('data_value', 'data_key')->toArray();
		$previewTherapists = \App\Models\TherapistServices::with('therapist')->get()->unique('therapist_id')
        ->take(4);
        $totalTherapists = \App\Models\TherapistServices::distinct('therapist_id')->count('therapist_id');
	
        return view('homenew.ui.index', compact('previewTherapists', 'totalTherapists','siteInfo'));
    }	
	
	public function wellmindly(Request $Req){
			
		$siteInfo =SiteInfo :: pluck('data_value', 'data_key')->toArray();
		
		
		$previewTherapists = \App\Models\TherapistServices::with('therapist')->get()->unique('therapist_id')
        ->take(4);
        $totalTherapists = \App\Models\TherapistServices::distinct('therapist_id')->count('therapist_id');
	
        return view('homenew.ui.wellmindly', compact('previewTherapists', 'totalTherapists','siteInfo'));
    }
	
	

// public function allTherapists(Request $request)
// {
//     $query = TherapistDetails::query()
//         ->where('status', 1);

//     // Search
//     if ($request->filled('search')) {
//         $search = $request->search;
//         $query->where(function($q) use ($search) {
//             $q->where('first_name', 'like', "%{$search}%")
//               ->orWhere('middle_name', 'like', "%{$search}%")
//               ->orWhere('last_name', 'like', "%{$search}%")
//               ->orWhere('specialization', 'like', "%{$search}%")
//               ->orWhere('language', 'like', "%{$search}%");
//         });
//     }

//     // Filters
//     if ($request->filled('specialization')) {
//         $query->where('specialization', 'like', "%{$request->specialization}%");
//     }
//     if ($request->filled('language')) {
//     $langs = (array) $request->language; 
    
//     $query->where(function($q) use ($langs) {
//         foreach ($langs as $lang) {
//             $q->where('language', 'like', '%' . $lang . '%');
//         }
//     });
// }
//     if ($request->filled('gender')) {
//         $query->where('gender', $request->gender);
//     }
//     if ($request->filled('availability')) {
//         $query->where('availability', 'like', "%{$request->availability}%");
//     }
//     if ($request->filled('experience')) {
//         if ($request->experience === '3+ yrs') {
//             $query->whereRaw('CAST(experience AS UNSIGNED) >= 3');
//         } elseif ($request->experience === '7+ yrs') {
//             $query->whereRaw('CAST(experience AS UNSIGNED) >= 7');
//         }
//     }

//     $therapists = $query->get();

//     // Unique filter options from DB
//     $specializations = TherapistDetails::whereNotNull('specialization')
//         ->distinct()->pluck('specialization')->filter()->values();
    
//     // $languages = TherapistDetails::whereNotNull('language')
//     //     ->distinct()->pluck('language')->filter()->values();

//     $languages = TherapistDetails::whereNotNull('language')
//     ->pluck('language')
//     ->flatMap(function($lang) {
//         if (is_string($lang) && str_starts_with($lang, '[')) {
//             return json_decode($lang, true) ?? [$lang];
//         }
//         return [$lang];
//     })
//     ->unique()
//     ->filter()
//     ->values();
    
//     $genders = TherapistDetails::whereNotNull('gender')
//         ->distinct()->pluck('gender')->filter()->values();

//     return view('customer.therapist', compact(
//         'therapists', 'specializations', 'languages', 'genders'
//     ));
// }

public function allTherapists(Request $request)
{
    $query = TherapistDetails::query()->where('status', 1);

    // ── Search ──
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('middle_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('specialization', 'like', "%{$search}%")
              ->orWhere('language', 'like', "%{$search}%");
        });
    }

    // ── Filters ──
    if ($request->filled('specialization')) {
        $query->where('specialization', 'like', "%{$request->specialization}%");
    }

    // Language: Multiple OR logic (hindi + english dono select ho toh dono language wale aaye)
    if ($request->filled('language')) {
        $langs = (array) $request->language;
        $query->where(function($q) use ($langs) {
            foreach ($langs as $lang) {
                $q->orWhere('language', 'like', '%' . $lang . '%');
            }
        });
    }

    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }
    if ($request->filled('availability')) {
        $query->where('availability', 'like', "%{$request->availability}%");
    }              
    if ($request->filled('experience')) {
        if ($request->experience === '3+ yrs') {
            $query->whereRaw('CAST(experience AS UNSIGNED) >= 3');
        } elseif ($request->experience === '7+ yrs') {
            $query->whereRaw('CAST(experience AS UNSIGNED) >= 7');
        }
    }

    // Pagination (9 per page) + query string preserve
    $therapists = $query->paginate(10)->withQueryString();

    // ── Filter options ──
    $specializations = TherapistDetails::whereNotNull('specialization')
        ->distinct()->pluck('specialization')->filter()->values();

    $languages = TherapistDetails::whereNotNull('language')
        ->pluck('language')
        ->flatMap(function($lang) {
            if (is_string($lang) && str_starts_with($lang, '[')) {
                return json_decode($lang, true) ?? [$lang];
            }
            return [$lang];
        })
        ->unique()
        ->filter()
        ->values();

    $genders = TherapistDetails::whereNotNull('gender')
        ->distinct()->pluck('gender')->filter()->values();

    // ── AJAX Response ──
    if ($request->ajax()) {
        return response()->json([
            'html' => view('customer.partials.therapist_cards', compact('therapists'))->render()
        ]);
    }

    return view('customer.therapist', compact(
        'therapists', 'specializations', 'languages', 'genders'
    ));
}
	

public function therapistProfile($id)
{
    $therapist = TherapistDetails::with(['user', 'availabilities'])
        ->where('id', $id)
        ->where('status', 1)
        ->firstOrFail(); 

// dd(
//     'Therapist ID: ' . $therapist->id,
//     'Therapist Table: ' . $therapist->getTable(),
//     'Total availabilities: ' . $therapist->availabilities()->count()
// );

    $availability = [];
foreach ($therapist->availabilities as $slot) { 
    // Empty slots skip kar de
    if (empty($slot->start_time) || empty($slot->end_time)) {
        continue;
    }
    
    $availability[$slot->day_name][] = $slot->start_time . ' - ' . $slot->end_time;
}


$therapistReviews = \App\Models\TherapistReview::where('therapist_id', $therapist->user_id)
    ->where('is_visible', 1)
    ->with('customer')
    ->latest()
    ->paginate(2);


$averageRating = $therapistReviews->avg('rating') ?? 0;
$totalReviews = $therapistReviews->count();

// Rating distribution (1-5 stars count)
$ratingDistribution = [];
for ($i = 5; $i >= 1; $i--) {
    $ratingDistribution[$i] = $therapistReviews->where('rating', $i)->count();
}


    return view('customer.therapist-profile', compact('therapist', 'availability','therapistReviews', 
    'averageRating','totalReviews','ratingDistribution'));
}


    public function patientDashboard()
    {
        $user = auth()->user();
        $bookings = \App\Models\TherapyBooking::with(['therapist', 'therapistDetails', 'service'])
            ->where('customer_id', $user->id)
            ->latest()
            ->get();

        return view('customer.dashboard', compact('user', 'bookings'));
    }

    public function healthcare()
    {
        return view('homenew.ui.healthcare');
    }

     public function caregiver()
    {
        return view('homenew.ui.caregiver');
    }

    public function contact()
    {
        return view('contact_usnew');
    }

     public function about()
    {
        return view('homenew.ui.about');
    }

        /**
     * Resources Page - Show Blogs
     */
    public function resource()
    {
        $blogs = \App\Models\Blog::published()
            ->with('category')
            ->latest()
            ->get();

        $categories = \App\Models\BlogCategory::active()
            ->orderBy('sort_order')
            ->get();

        return view('homenew.ui.resources', compact('blogs', 'categories'));
    }

    /**
     * Blog Detail Page
     */
    // public function blogDetail($slug)
    // {
    //     $blog = \App\Models\Blog::published()
    //         ->with(['category', 'author'])
    //         ->where('slug', $slug)
    //         ->firstOrFail();

    //     $blog->increment('views');

    //     return view('homenew.ui.blog_detail', compact('blog'));
    // }
    public function blogDetail($slug)
{
    $blog = \App\Models\Blog::published()
        ->with(['category', 'author'])
        ->where('slug', $slug)
        ->first();

    // If blog does not exist, or is not published anymore,
    // redirect to the resources page with a flash message
    // instead of showing the default 404 page.
    if (!$blog) {
        return redirect()
            ->route('resource')
            ->with('error', 'This page does not exist or is inactive at the moment.');
    }

    $blog->increment('views');

    return view('homenew.ui.blog_detail', compact('blog'));
}
}


	

