Add-Type -AssemblyName System.IO.Compression.FileSystem
$zipPath = "c:\Users\www\Desktop\First Mobile App\Rentra_PRD_v1.0.docx"
$zip = [System.IO.Compression.ZipFile]::OpenRead($zipPath)
$entry = $zip.Entries | Where-Object { $_.FullName -eq 'word/document.xml' }
$stream = $entry.Open()
$reader = New-Object System.IO.StreamReader($stream)
$xmlString = $reader.ReadToEnd()
$reader.Close()
$stream.Close()
$zip.Dispose()

$xml = [xml]$xmlString
$ns = New-Object System.Xml.XmlNamespaceManager($xml.NameTable)
$ns.AddNamespace("w", "http://schemas.openxmlformats.org/wordprocessingml/2006/main")
$nodes = $xml.SelectNodes("//w:p", $ns)
$text = ""
foreach ($node in $nodes) {
    $text += $node.InnerText + "`n"
}
$text | Out-File -FilePath "c:\Users\www\Desktop\First Mobile App\prd_text.txt" -Encoding utf8
