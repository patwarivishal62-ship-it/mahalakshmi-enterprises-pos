' Mahalakshmi POS - silent start (Start Menu / Desktop / Startup icons).
' Starts the POS hidden and opens it in the default browser.
' Pre-checks the Visual C++ runtime PHP+MySQL need: if php.exe cannot start,
' there is no PHP code left to show an error, so this script handles it.
Option Explicit
Dim fso, sh, here, root, php, launcher, sys, needNew, need2013, answer
Dim ranNew, ran13, stillNew, still13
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

sys = fso.GetSpecialFolder(1).Path ' System32
' DLLs may be in System32 OR shipped inside the install (app-local: runtime\php,
' runtime\mysql\bin) - either location works for the exes in this folder.
Dim phpDir, mysqlBin, have140, have1401, have120
phpDir = root & "\runtime\php"
mysqlBin = root & "\runtime\mysql\bin"
have140 = fso.FileExists(fso.BuildPath(sys, "vcruntime140.dll")) Or fso.FileExists(fso.BuildPath(phpDir, "vcruntime140.dll"))
have1401 = fso.FileExists(fso.BuildPath(sys, "vcruntime140_1.dll")) Or fso.FileExists(fso.BuildPath(phpDir, "vcruntime140_1.dll"))
have120 = fso.FileExists(fso.BuildPath(sys, "vcruntime120.dll")) Or fso.FileExists(fso.BuildPath(mysqlBin, "vcruntime120.dll"))
needNew = False
need2013 = False
If Not have140 Then needNew = True
If Not have1401 Then needNew = True
If Not have120 Then need2013 = True

If needNew Or need2013 Then
  answer = MsgBox("Mahalakshmi POS needs a Windows component that is missing" & vbCrLf & _
                  "and cannot start until it is installed." & vbCrLf & vbCrLf & _
                  "Click Yes to install it now (Windows will ask permission)," & vbCrLf & _
                  "then click the Mahalakshmi POS icon again.", _
                  52, "Mahalakshmi POS")
  If answer = 6 Then
    ranNew = False
    ran13 = False
    On Error Resume Next
    If needNew And fso.FileExists(root & "\runtime\redist\vc_redist.x64.exe") Then
      sh.Run """" & root & "\runtime\redist\vc_redist.x64.exe"" /install /quiet /norestart", 1, True
      If Err.Number = 0 Then ranNew = True
      Err.Clear
    End If
    If need2013 And fso.FileExists(root & "\runtime\redist\vcredist_x64_2013.exe") Then
      sh.Run """" & root & "\runtime\redist\vcredist_x64_2013.exe"" /install /quiet /norestart", 1, True
      If Err.Number = 0 Then ran13 = True
      Err.Clear
    End If
    On Error GoTo 0

    stillNew = Not (have140 Or fso.FileExists(fso.BuildPath(sys, "vcruntime140.dll")) Or fso.FileExists(fso.BuildPath(phpDir, "vcruntime140.dll")))
    stillNew = stillNew Or Not (have1401 Or fso.FileExists(fso.BuildPath(sys, "vcruntime140_1.dll")) Or fso.FileExists(fso.BuildPath(phpDir, "vcruntime140_1.dll")))
    still13 = Not (have120 Or fso.FileExists(fso.BuildPath(sys, "vcruntime120.dll")) Or fso.FileExists(fso.BuildPath(mysqlBin, "vcruntime120.dll")))

    If Not stillNew And Not still13 Then
      MsgBox "Installation finished." & vbCrLf & vbCrLf & _
             "Now click the Mahalakshmi POS icon again.", 64, "Mahalakshmi POS"
    ElseIf Not ranNew And Not ran13 Then
      MsgBox "The repair files in this installation appear damaged." & vbCrLf & vbCrLf & _
             "Re-download MahalakshmiPOS-Setup from GitHub Releases," & vbCrLf & _
             "run it once, then click the icon again.", 48, "Mahalakshmi POS"
    Else
      MsgBox "Some components are still missing after the install." & vbCrLf & vbCrLf & _
             "Open the program folder, run bin\start.bat," & vbCrLf & _
             "and send the message it shows.", 48, "Mahalakshmi POS"
    End If
  Else
    MsgBox "Without this component the POS cannot run." & vbCrLf & _
           "You can install it later from the program folder: runtime\redist\", 48, "Mahalakshmi POS"
  End If
  WScript.Quit 1
End If

' window style 0 = hidden, False = return immediately
sh.Run """" & php & """ """ & launcher & """ start", 0, False
