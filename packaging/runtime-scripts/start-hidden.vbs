' Mahalakshmi POS - silent start (used by Start Menu / Desktop / Startup icons).
' Starts the POS hidden and opens it in the default browser.
' Pre-checks the Visual C++ runtime PHP needs, because if php.exe cannot
' start there is no PHP code left to show an error.
Option Explicit
Dim fso, sh, here, root, php, launcher, sys, needNew, need2013, answer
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

' --- Visual C++ runtime check (php.exe / mysqld.exe need these DLLs) ---
sys = fso.GetSpecialFolder(1).Path ' System32
needNew = False
need2013 = False
If Not fso.FileExists(fso.BuildPath(sys, "vcruntime140.dll")) Then needNew = True
If Not fso.FileExists(fso.BuildPath(sys, "vcruntime140_1.dll")) Then needNew = True
If Not fso.FileExists(fso.BuildPath(sys, "vcruntime120.dll")) Then need2013 = True

If needNew Or need2013 Then
  answer = MsgBox("Mahalakshmi POS needs a Windows component that is missing" & vbCrLf & _
                  "and cannot start until it is installed." & vbCrLf & vbCrLf & _
                  "Click Yes to install it now (Windows will ask permission)," & vbCrLf & _
                  "then click the Mahalakshmi POS icon again.", _
                  52, "Mahalakshmi POS") ' vbYesNo + vbExclamation
  If answer = 6 Then
    If needNew And fso.FileExists(root & "\runtime\redist\vc_redist.x64.exe") Then
      sh.Run """" & root & "\runtime\redist\vc_redist.x64.exe"" /install /quiet /norestart", 1, True
    End If
    If need2013 And fso.FileExists(root & "\runtime\redist\vcredist_x64_2013.exe") Then
      sh.Run """" & root & "\runtime\redist\vcredist_x64_2013.exe"" /install /quiet /norestart", 1, True
    End If
    MsgBox "Installation finished." & vbCrLf & vbCrLf & _
           "Now click the Mahalakshmi POS icon again.", 64, "Mahalakshmi POS"
  Else
    MsgBox "Without this component the POS cannot run." & vbCrLf & _
           "Install it later from the program folder:" & vbCrLf & _
           "runtime\redist\", 48, "Mahalakshmi POS"
  End If
  WScript.Quit 1
End If

' window style 0 = hidden, False = return immediately (launcher exits after
' starting the background services and opening the browser)
sh.Run """" & php & """ """ & launcher & """ start", 0, False
