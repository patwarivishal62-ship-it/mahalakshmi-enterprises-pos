' Mahalakshmi POS - silent start (used by Start Menu / Desktop / Startup icons).
' Starts the POS hidden and opens it in the default browser.
Option Explicit
Dim fso, sh, here, root, php, launcher
Set fso = CreateObject("Scripting.FileSystemObject")
Set sh = CreateObject("WScript.Shell")
here = fso.GetParentFolderName(WScript.ScriptFullName)
root = fso.GetParentFolderName(here)
php = root & "\runtime\php\php.exe"
launcher = here & "\launcher.php"

If Not fso.FileExists(php) Then
  MsgBox "Mahalakshmi POS is not installed correctly." & vbCrLf & vbCrLf & _
         "Missing file:" & vbCrLf & php & vbCrLf & vbCrLf & _
         "Please run the installer again.", 48, "Mahalakshmi POS"
  WScript.Quit 1
End If

' window style 0 = hidden, False = return immediately (launcher exits after
' starting the background services and opening the browser)
sh.Run """" & php & """ """ & launcher & """ start", 0, False
