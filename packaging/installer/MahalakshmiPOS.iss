; Mahalakshmi POS - Inno Setup script
; Compiled by packaging\build.ps1 (payload is staged at build\stage\MahalakshmiPOS).
; Per-user install (no admin rights needed): everything lives in
; {localappdata}\Mahalakshmi POS including the database.

#ifndef MyAppVersion
  #define MyAppVersion "1.0.0"
#endif
#define MyAppName "Mahalakshmi POS"
#define MyAppPublisher "Mahalakshmi Enterprises"

[Setup]
AppId={{7E1D4B02-9F3C-4A68-8B77-4D6E5F20A9C1}
AppName={#MyAppName}
AppVersion={#MyAppVersion}
AppPublisher={#MyAppPublisher}
DefaultDirName={localappdata}\Mahalakshmi POS
DisableProgramGroupPage=yes
PrivilegesRequired=lowest
OutputDir=..\build\dist
OutputBaseFilename=MahalakshmiPOS-Setup-{#MyAppVersion}
Compression=lzma2/max
SolidCompression=yes
WizardStyle=modern
ArchitecturesAllowed=x64
ArchitecturesInstallIn64BitMode=x64
UninstallDisplayName={#MyAppName}
UninstallDisplayIcon={app}\bin\start-hidden.vbs

[Languages]
Name: "english"; MessagesFile: "compiler:Default.isl"

[Tasks]
Name: "desktopicon"; Description: "Create a &desktop icon"; GroupDescription: "Additional shortcuts:"
Name: "autostart"; Description: "Start automatically when I &log in (recommended for a billing PC)"; GroupDescription: "Startup:"

[Files]
Source: "..\build\stage\MahalakshmiPOS\*"; DestDir: "{app}"; Flags: recursesubdirs ignoreversion

[Icons]
Name: "{autoprograms}\{#MyAppName}"; Filename: "{app}\bin\start-hidden.vbs"
Name: "{autoprograms}\{#MyAppName} - program folder"; Filename: "{app}"
Name: "{autodesktop}\{#MyAppName}"; Filename: "{app}\bin\start-hidden.vbs"; Tasks: desktopicon
Name: "{userstartup}\{#MyAppName}"; Filename: "{app}\bin\start-hidden.vbs"; Tasks: autostart

[Run]
Filename: "{app}\bin\start-hidden.vbs"; Description: "Launch {#MyAppName} now"; Flags: postinstall shellexec nowait
Filename: "explorer.exe"; Parameters: "{app}"; Description: "Open the program folder (files, data, logs)"; Flags: postinstall nowait unchecked

[UninstallRun]
Filename: "{app}\bin\stop.bat"; RunOnceId: "StopPOS"; Flags: runhidden waituntilterminated
