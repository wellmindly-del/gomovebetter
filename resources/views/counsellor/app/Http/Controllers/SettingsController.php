<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Show the settings form
     */
    public function index()
    {
        $favicon = Settings::where('option_key', 'site_favicon')->first();
        $siteTitle = Settings::where('option_key', 'site_title')->first();
        $siteLogo = Settings::where('option_key', 'site_logo')->first();
        return view('admin.settings.index', compact('favicon', 'siteTitle', 'siteLogo'));
    }

    /**
     * Update favicon
     */
    public function updateFavicon(Request $request)
    {
        $request->validate([
            'favicon' => 'required|image|mimes:ico,png,jpg,jpeg|max:2048',
        ]);

        // Old favicon delete karo agar exist karta hai
        $oldSetting = Settings::where('option_key', 'site_favicon')->first();
        if ($oldSetting && $oldSetting->option_value) {
            $oldPath = public_path('assets/img/' . $oldSetting->option_value);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // New favicon upload karo
        $file = $request->file('favicon');
        $fileName = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
        
        // public/assets/img/ mein save karo
        $file->move(public_path('assets/img'), $fileName);

        // Database mein update karo ya create karo
        Settings::updateOrCreate(
            ['option_key' => 'site_favicon'],
            ['option_value' => $fileName]
        );

        return redirect()->back()->with('success', 'Favicon successfully updated!');
    }

    /**
     * Delete favicon
     */
    public function deleteFavicon()
    {
        $setting = Settings::where('option_key', 'site_favicon')->first();
        
        if ($setting && $setting->option_value) {
            $path = public_path('assets/img/' . $setting->option_value);
            if (file_exists($path)) {
                unlink($path);
            }
            $setting->delete();
        }

        return redirect()->back()->with('success', 'Favicon removed successfully!');
    }

        /**
     * Update site title
     */
    public function updateTitle(Request $request)
    {
        $request->validate([
            'site_title' => 'required|string|max:255',
        ], [
            'site_title.required' => 'Please enter a site title.',
            'site_title.max' => 'Site title must not exceed 255 characters.',
        ]);

        try {
            Settings::updateOrCreate(
                ['option_key' => 'site_title'],
                ['option_value' => $request->site_title]
            );

            return redirect()->back()->with('success', 'Site title updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update title: ' . $e->getMessage());
        }
    }

    /**
     * Update site logo
     */
    public function updateLogo(Request $request)
    {
        $request->validate([
            'site_logo' => 'required|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
        ], [
            'site_logo.required' => 'Please select a logo image to upload.',
            'site_logo.image' => 'The file must be a valid image.',
            'site_logo.mimes' => 'Only .png, .jpg, .jpeg, .svg, .webp files are allowed.',
            'site_logo.max' => 'Image size must be less than 2MB.',
        ]);

        try {
            // Old logo delete
            $oldSetting = Settings::where('option_key', 'site_logo')->first();
            if ($oldSetting && $oldSetting->option_value) {
                $oldPath = public_path('assets/img/' . $oldSetting->option_value);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $file = $request->file('site_logo');
            $fileName = 'logo_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            $uploadPath = public_path('assets/img');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file->move($uploadPath, $fileName);

            Settings::updateOrCreate(
                ['option_key' => 'site_logo'],
                ['option_value' => $fileName]
            );

            return redirect()->back()->with('success', 'Site logo updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Remove site logo
     */
    public function deleteLogo() 
    {
        try {
            $setting = Settings::where('option_key', 'site_logo')->first();
            
            if ($setting && $setting->option_value) {
                $path = public_path('assets/img/' . $setting->option_value);
                if (file_exists($path)) {
                    unlink($path);
                }
                $setting->delete();
            }

            return redirect()->back()->with('success', 'Site logo removed successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to remove logo: ' . $e->getMessage());
        }
    }
}