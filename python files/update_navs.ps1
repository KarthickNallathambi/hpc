$indexContent = [System.IO.File]::ReadAllText('index.html')
if ($indexContent -match '(?s)(<!-- Start Navbar Area Start -->.*?<!-- End Responsive Navbar Area -->)') {
    $navTemplate = $matches[1]
    
    # Remove active class from index.html in the template
    $navTemplate = $navTemplate -replace "class='nav-link active' href='index.html'", "class='nav-link' href='index.html'"
    $navTemplate = $navTemplate -replace "class='accordion-link without-icon active' href='index.html'", "class='accordion-link without-icon' href='index.html'"

    $files = Get-ChildItem -Filter *.html | Where-Object { $_.Name -ne 'index.html' }
    foreach ($file in $files) {
        $content = [System.IO.File]::ReadAllText($file.FullName)
        
        # Regex to match the old navbar area. It starts with one of the comments and ends with <!-- End Responsive Navbar Area --> or a sequence of closing divs.
        $regex = '(?s)(?:<!-- Start Top Navbar Area -->\s*<div class="top-area">.*?<!-- End Top Navbar Area -->\s*)?(?:<!-- Navbar Area Start -->|<!-- Start Navbar Area Start -->)(.*?)(?:<!-- End Responsive Navbar Area -->|</div>\s*</div>\s*</div>\s*(?=<!-- Start))'
        
        if ($content -match $regex) {
            $fileName = $file.Name
            $customNav = $navTemplate
            
            # Make the link for this file active
            # For Desktop: <a class='nav-link' href='about-us.html'> -> <a class='nav-link active' href='about-us.html'>
            $customNav = $customNav -replace "(class='nav-link') (href='$fileName')", '$1 active $2'
            
            # For Mobile: <a class='accordion-link' href='about-us.html'> -> <a class='accordion-link active' href='about-us.html'>
            $customNav = $customNav -replace "(class='accordion-link') (href='$fileName')", '$1 active $2'
            
            # For Mobile without-icon (e.g. contact-us):
            $customNav = $customNav -replace "(class='accordion-link without-icon') (href='$fileName')", '$1 active $2'

            # Also, we should make the parent dropdown active!
            # We can use regex to find the dropdown-toggle that comes before our active link in the desktop nav
            # Wait, a simpler way: just replace the whole content.
            
            # We'll just put the customized nav into the file
            $newContent = $content -replace $regex, $customNav
            
            # Ensure there's a trailing newline or so if needed, but replace does it fine.
            [System.IO.File]::WriteAllText($file.FullName, $newContent)
            Write-Host "Updated $($file.Name)"
        } else {
            Write-Host "Could not match navbar in $($file.Name)"
        }
    }
} else {
    Write-Host "Could not find navbar in index.html"
}