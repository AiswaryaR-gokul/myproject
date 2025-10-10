<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $user->name }} - Profile Details</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            margin: 40px;
            color: #333;
            line-height: 1.4;
        }

        h2 {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .profile-image-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-image {
            width: 150px;
            height: 150px;
            margin: 0 auto;
        }

        .profile-image img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #666;
        }

        .details {
            max-width: 600px;
            margin: 0 auto;
        }

        .details p {
            margin: 15px 0;
            font-size: 16px;
            padding: 8px 0;
        }

        .label {
            font-weight: bold;
            width: 200px;
            display: inline-block;
        }

        hr {
            margin: 30px 0;
            border: 0;
            border-top: 1px solid #aaa;
        }

        .footer {
            text-align: center;
            font-size: 14px;
            color: #777;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <h2>Employee Profile</h2>

    <div class="profile-image-container">
        <div class="profile-image">
            @php
                // Get profile picture from USER table (not employee)
                $profilePicture = $user->profile_picture;
                $imageData = null;
                
                if ($profilePicture) {
                    // Try the storage path where profile pictures are actually stored
                    $imagePath = storage_path('app/public/' . $profilePicture);
                    
                    if (file_exists($imagePath)) {
                        // Get image extension
                        $extension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
                        
                        // Determine MIME type based on extension
                        $mimeTypes = [
                            'jpg' => 'jpeg',
                            'jpeg' => 'jpeg', 
                            'png' => 'png',
                            'gif' => 'gif',
                            'bmp' => 'bmp',
                            'webp' => 'webp'
                        ];
                        
                        $mimeType = $mimeTypes[$extension] ?? 'jpeg';
                        
                        try {
                            // Encode image to base64
                            $imageContent = file_get_contents($imagePath);
                            $base64 = base64_encode($imageContent);
                            $imageData = "data:image/{$mimeType};base64,{$base64}";
                        } catch (\Exception $e) {
                            // If error, fall back to default
                            $imageData = null;
                        }
                    }
                }
                
                // If no valid image found, use default
                if (!$imageData) {
                    $defaultPath = public_path('images/default-avatar.png');
                    if (file_exists($defaultPath)) {
                        try {
                            $defaultContent = file_get_contents($defaultPath);
                            $base64 = base64_encode($defaultContent);
                            $imageData = "data:image/png;base64,{$base64}";
                        } catch (\Exception $e) {
                            // Ultimate fallback SVG
                            $imageData = 'data:image/svg+xml;base64,' . base64_encode('
                                <svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4" fill="#666"/>
                                    <path d="M12 14c-5 0-9 4-9 9h18c0-5-4-9-9-9z" fill="#666"/>
                                </svg>
                            ');
                        }
                    } else {
                        // Ultimate fallback SVG
                        $imageData = 'data:image/svg+xml;base64,' . base64_encode('
                            <svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4" fill="#666"/>
                                <path d="M12 14c-5 0-9 4-9 9h18c0-5-4-9-9-9z" fill="#666"/>
                            </svg>
                        ');
                    }
                }
            @endphp

            <img src="{{ $imageData }}" alt="Profile Picture">
        </div>
    </div>

    <div class="details">
        <p><span class="label">Name:</span> {{ $user->name }}</p>
        <p><span class="label">Email:</span> {{ $user->email }}</p>
        <p><span class="label">Role:</span> {{ $user->getRoleNames()->first() ?? 'N/A' }}</p>
        <p><span class="label">Employee Code:</span> {{ $employee->employee_code ?? 'N/A' }}</p>
        <p><span class="label">Company:</span> {{ $employee->company->company_name ?? 'N/A' }}</p>
        <p><span class="label">Address:</span> {{ $employee->address ?? 'N/A' }}</p>
        <p><span class="label">Mobile:</span> {{ $employee->mobile_number ?? 'N/A' }}</p>
        <p><span class="label">Status:</span> {{ $employee->status ? 'Active' : 'Inactive' }}</p>
    </div>

    <hr>

    <div class="footer">
        <p>Generated on {{ now()->format('d M Y, h:i A') }}</p>
    </div>
</body>
</html>