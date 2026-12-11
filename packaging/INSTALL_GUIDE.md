# Mahalakshmi POS — Install Guide (one page)

For the person installing / operating the software on a shop PC.

## 1. Build the installer (once, on any Windows PC with internet)

1. Copy the whole project folder to the PC.
2. Open **PowerShell** in that folder and run:

   ```powershell
   powershell -ExecutionPolicy Bypass -File packaging\build.ps1
   ```

3. When it finishes, the installer is at
   `packaging\build\dist\MahalakshmiPOS-Setup-1.0.0.exe`
   (copy this file wherever you need — the target PC does **not** need internet).

## 2. Install (on each PC that will run the POS)

1. Double-click `MahalakshmiPOS-Setup-...exe`.
2. Click **Yes** if Windows asks for permission, then **Next → Install → Finish**.
   (Tick *Desktop icon*; tick *Start automatically* on the main billing PC.)
3. Done — a **Mahalakshmi POS** icon appears, the program folder is created
   (under `C:\Users\<name>\AppData\Local\Mahalakshmi POS` — tick *Open the
   program folder* at the end of setup, or use the **Mahalakshmi POS - program
   folder** shortcut in the Start Menu, to see the files).

## 3. First run

- Double-click the **Mahalakshmi POS** icon → the software opens in the browser.
- First start takes ~30 seconds (it creates the empty database).
- If a popup says a **Windows component (Visual C++)** is missing → click **Yes**
  once, then click the icon again. That is the only extra step Windows may ask.

## 4. Your data (important)

- **Nothing is pre-filled.** Tables start completely empty — you enter your own
  customers, stock, units, GST rates.
- **Everything you enter stays saved** — invoices, stock changes, customers —
  until **you** delete it. Closing the PC, restarting, or power cuts do not
  remove it (the database recovers itself).
- **Backup:** stop the POS (double-click `bin\stop.bat` in the program folder),
  copy the whole `data` folder somewhere safe.
- **Start over empty:** stop the POS, delete the `data` folder, start again.

## 5. Optional — open the POS from a phone

On the billing PC run `bin\start.bat --lan`, click **Allow** on the Windows
firewall prompt, and open the address it prints (e.g. `http://192.168.1.5:8080`)
in the phone's browser. The PC must be on.

## 6. If something goes wrong

- Icon does nothing → open the program folder, run `bin\start.bat` from there —
  it shows the exact error; details are in `logs\launcher.log`.
- Full troubleshooting table: `packaging\README.md`.
