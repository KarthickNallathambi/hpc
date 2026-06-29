$files = Get-ChildItem -Filter *.html | Where-Object { $_.Name -ne 'index.html' }
foreach ($file in $files) {
    $content = [System.IO.File]::ReadAllText($file.FullName)
    
    # desktop parent active
    $content = [System.Text.RegularExpressions.Regex]::Replace($content, 'class="dropdown-toggle nav-link"(?=\s*>\s*[^<]+</a>\s*<ul class="dropdown-menu">.*?class=''nav-link active'')', 'class="dropdown-toggle nav-link active"', [System.Text.RegularExpressions.RegexOptions]::Singleline)

    # mobile parent active
    $content = [System.Text.RegularExpressions.Regex]::Replace($content, 'class="accordion-button collapsed"(?=[^>]*>.*?class=''accordion-link active'')', 'class="accordion-button collapsed active"', [System.Text.RegularExpressions.RegexOptions]::Singleline)

    # also mobile parent active for "without-icon active"
    $content = [System.Text.RegularExpressions.Regex]::Replace($content, 'class="accordion-button collapsed"(?=[^>]*>.*?class=''accordion-link without-icon active'')', 'class="accordion-button collapsed active"', [System.Text.RegularExpressions.RegexOptions]::Singleline)

    [System.IO.File]::WriteAllText($file.FullName, $content)
}
Write-Host "Fixed parent active classes"