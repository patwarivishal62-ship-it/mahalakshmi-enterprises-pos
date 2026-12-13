' Mahalakshmi POS - silent start (Start Menu / Desktop / Startup icons).
' Starts the POS hidden and opens it in the default browser.
' Pre-checks the Visual C++ runtime PHP+MySQL need: if php.exe cannot start,
' there is no PHP code left to show an error, so this script handles it.
Option Explicit
Dim fso, sh, here, root, php, launcher, sys, needNew, answer
Dim ranNew, stillNew
Dim rc, last, lp, tf, txt, cmd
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
Dim phpDir, have140, have1401
phpDir = root & "\runtime\php"
have140 = fso.FileExists(fso.BuildPath(sys, "vcruntime140.dll")) Or fso.FileExists(fso.BuildPath(phpDir, "vcruntime140.dll"))
have1401 = fso.FileExists(fso.BuildPath(sys, "vcruntime140_1.dll")) Or fso.FileExists(fso.BuildPath(phpDir, "vcruntime140_1.dll"))
needNew = False
If Not have140 Then needNew = True
If Not have1401 Then needNew = True

If needNew Then
  answer = MsgBox("Mahalakshmi POS needs a Windows component that is missing" & vbCrLf & _
                  "and cannot start until it is installed." & vbCrLf & vbCrLf & _
                  "Click Yes to install it now (Windows will ask permission)," & vbCrLf & _
                  "then click the Mahalakshmi POS icon again.", _
                  52, "Mahalakshmi POS")
  If answer = 6 Then
    ranNew = False
    On Error Resume Next
    If fso.FileExists(root & "\runtime\redist\vc_redist.x64.exe") Then
      sh.Run """" & root & "\runtime\redist\vc_redist.x64.exe"" /install /quiet /norestart", 1, True
      If Err.Number = 0 Then ranNew = True
      Err.Clear
    End If
    On Error GoTo 0

    stillNew = Not (fso.FileExists(fso.BuildPath(sys, "vcruntime140.dll")) Or fso.FileExists(fso.BuildPath(phpDir, "vcruntime140.dll")))
    stillNew = stillNew Or Not (fso.FileExists(fso.BuildPath(sys, "vcruntime140_1.dll")) Or fso.FileExists(fso.BuildPath(phpDir, "vcruntime140_1.dll")))

    If Not stillNew Then
      MsgBox "Installation finished." & vbCrLf & vbCrLf & _
             "Now click the Mahalakshmi POS icon again.", 64, "Mahalakshmi POS"
    ElseIf Not ranNew Then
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

' window style 0 = hidden, True = wait for the launcher to finish
cmd = """" & php & """" & " " & """" & launcher & """" & " start"
rc = sh.Run(cmd, 0, True)
If rc <> 0 Then
  last = ""
  lp = root & "\logs\launcher.log"
  If fso.FileExists(lp) Then
    On Error Resume Next
    Set tf = fso.OpenTextFile(lp, 1)
    txt = tf.ReadAll
    tf.Close
    On Error GoTo 0
    If Err.Number = 0 Then
      If Len(txt) > 1400 Then last = Right(txt, 1400) Else last = txt
    End If
    Err.Clear
  End If
  MsgBox "Mahalakshmi POS could not start." & vbCrLf & vbCrLf & last & vbCrLf & vbCrLf & _
         "Run bin\start.bat in the program folder for the full message.", 48, "Mahalakshmi POS"
  If fso.FileExists(lp) Then
    If MsgBox("Open the full log now? A screenshot of it lets me fix the exact error.", vbYesNo + vbQuestion, "Mahalakshmi POS") = vbYes Then
      CreateObject("WScript.Shell").Run "notepad.exe """ & lp & """", 1, False
    End If
  End If
End If
