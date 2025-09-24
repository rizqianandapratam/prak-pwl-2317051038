<div style="min-height: 100vh; display: flex; justify-content: center; align-items: center; background: linear-gradient(135deg, #4facfe, #00f2fe); font-family: Arial, sans-serif;">

    <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); text-align: center; width: 300px;">
        
        <!-- Foto Profil -->
        <div style="width: 120px; height: 120px; border-radius: 50%; background: #f0f0f0; margin: auto; display: flex; align-items: center; justify-content: center; box-shadow: inset 0 0 10px rgba(0,0,0,0.1);">
            <span style="font-size: 50px; color: #888;">👤</span>
        </div>

        <!-- Data Mahasiswa -->
        <div style="margin-top: 25px;">
            <div style="background-color: #e3f2fd; padding: 12px; margin-bottom: 12px; border-radius: 8px; font-size: 16px; font-weight: bold; color: #1565c0;">
                Nama : {{ $nama }}
            </div>
            <div style="background-color: #e8f5e9; padding: 12px; margin-bottom: 12px; border-radius: 8px; font-size: 16px; font-weight: bold; color: #2e7d32;">
                Kelas : {{ $kelas }}
            </div>
            <div style="background-color: #fff3e0; padding: 12px; border-radius: 8px; font-size: 16px; font-weight: bold; color: #ef6c00;">
                NPM : {{ $npm }}
            </div>
        </div>
    </div>
</div>
