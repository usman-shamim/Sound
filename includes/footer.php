<?php
// shared footer included across site
$year = date('Y');
?>
<footer style="background: linear-gradient(180deg, rgba(15,23,42,0.9), rgba(15,23,42,0.95)); border-top: 1px solid rgba(124,58,237,0.08); color: #cbd5e1; padding: 2.5rem 0;">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-md-4">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="width:48px;height:48px;border-radius:8px;background:linear-gradient(135deg,#7c3aed,#ec4899);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:1.2rem">S</div>
                    <div>
                        <div style="font-weight:800;color:#fff;">SOUND Group</div>
                        <div style="font-size:.9rem;color:#94a3b8">Music & entertainment — discover, play and share</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 text-md-center">
                <nav style="display:flex;gap:18px;justify-content:center;flex-wrap:wrap">
                    <a href="index2.php" style="color:#cbd5e1;text-decoration:none;font-weight:600">Home</a>
                    <a href="music.php" style="color:#cbd5e1;text-decoration:none;font-weight:600">Music</a>
                    <a href="videos.php" style="color:#cbd5e1;text-decoration:none;font-weight:600">Videos</a>
                    <a href="contact.php" style="color:#cbd5e1;text-decoration:none;font-weight:600">Contact</a>
                </nav>
            </div>

            <div class="col-md-4 text-md-end d-none d-md-block">
                <div style="display:flex;align-items:center;justify-content:flex-end;gap:10px">
                    <a href="#" style="color:#fff; background:transparent; padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px"><i class="bi bi-facebook"></i></a>
                    <a href="#" style="color:#fff; background:transparent; padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px"><i class="bi bi-twitter"></i></a>
                    <a href="#" style="color:#fff; background:transparent; padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
        </div>

        <div style="border-top:1px solid rgba(255,255,255,0.03);margin-top:1rem;padding-top:1rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
            <div style="color:#9aa6b6;font-size:.9rem">&copy; <?php echo $year; ?> SOUND Group — Modern Entertainment Hub. All rights reserved.</div>
            <div style="color:#9aa6b6;font-size:.9rem">Built with ❤️ — <a href="#" style="color:#cbd5e1;text-decoration:none">Terms</a> · <a href="#" style="color:#cbd5e1;text-decoration:none">Privacy</a></div>
        </div>
    </div>
</footer>
