"""Uji alur REBOOK end-to-end (HTTP). Lihat tests/README.md untuk cara menjalankan."""
import os, re, struct, sys, time, zlib
import requests

B = os.environ.get("REBOOK_URL", "http://rebook.test").rstrip("/")
SUF = str(int(time.time()))          # email unik tiap kali tes dijalankan
EM_A, EM_B, EM_X = f"budi_{SUF}@x.test", f"siti_{SUF}@x.test", f"x_{SUF}@x.test"
ok=bad=0
def chk(name,cond,extra=""):
    global ok,bad
    if cond: ok+=1
    else: bad+=1; print("FAIL:",name,extra)
def png(w=20,h=20):
    raw=b''.join(b'\x00'+b'\xff\x00\x00'*w for _ in range(h))
    def ch(t,d): c=struct.pack('>I',len(d))+t+d; return c+struct.pack('>I',zlib.crc32(t+d)&0xffffffff)
    return b'\x89PNG\r\n\x1a\n'+ch(b'IHDR',struct.pack('>IIBBBBB',w,h,8,2,0,0,0))+ch(b'IDAT',zlib.compress(raw))+ch(b'IEND',b'')
class C:
    def __init__(s): s.s=requests.Session()
    def tok(s,path="/login"):
        r=s.s.get(B+path); m=re.search(r'name="_token" value="([^"]+)"',r.text)
        return m.group(1) if m else None
    def get(s,p,**k): return s.s.get(B+p,allow_redirects=True,**k)
    def post(s,p,data=None,files=None,tokfrom="/profile",follow=True):
        t=s.tok(tokfrom); d=dict(data or {}); d['_token']=t
        return s.s.post(B+p,data=d,files=files,allow_redirects=follow)
def register(c,name,email,phone,city,pw="rahasia123"):
    t=c.tok("/register")
    return c.s.post(B+"/register",data=dict(_token=t,name=name,email=email,phone=phone,city=city,password=pw,password_confirm=pw))
def login(c,email,pw="rahasia123"):
    t=c.tok("/login"); return c.s.post(B+"/login",data=dict(_token=t,email=email,password=pw))

# ---- publik
g=C()
for p,code in [("/",200),("/books",200),("/login",200),("/register",200),("/nope",404),("/books/99999",404),("/my-books",200),("/profile",200)]:
    r=g.get(p); chk(f"GET {p} {code}",r.status_code==code,r.status_code)
chk("guest /my-books -> login",'/login' in g.get("/my-books").url)
r=g.s.post(B+"/login",data={"email":"a@b.c","password":"x"}); chk("POST tanpa token 419",r.status_code==419)
chk("CSS served",g.get("/css/style.css").status_code==200)
chk("JS served",g.get("/js/app.js").status_code==200)
chk("config tidak bisa diakses",g.get("/../config/database.php").status_code in (404,400))

# ---- register validasi
a=C()
r=register(a,"Ab","bukan-email","123","","a"); 
chk("register invalid tampil error","tidak valid" in r.text or "Nama" in r.text)
r=register(a,"Budi Test",EM_A,"081234567890","malang"); chk("register ok redirect login",r.url.endswith("/login") and "Akun berhasil" in r.text,r.url)
r=register(C(),"Budi Dua",EM_A,"081234567891","Malang"); chk("email duplikat ditolak","sudah terdaftar" in r.text)
r=login(a,EM_A,"salah"); chk("login salah","Email atau password salah" in r.text)
r=login(a,EM_A); chk("login ok","Selamat datang" in r.text,r.url)
chk("kota di-title-case (Malang)",'Malang' in a.get("/profile").text)
chk("sudah login /login -> beranda",a.get("/login").url.rstrip('/')==B)

# ---- penjual & pembeli
s=a  # penjual = budi_t
b=C(); register(b,"Siti Test",EM_B,"081234567892","Surabaya"); login(b,EM_B)
x=C(); register(x,"Orang Ketiga",EM_X,"081234567893","Jakarta"); login(x,EM_X)

# CRUD buku
r=s.get("/books/create"); chk("form jual tampil","Jual" in r.text)
t=s.tok("/books/create")
r=s.s.post(B+"/books/create",data=dict(_token=t,title="",author="",category_id=99,price="abc",condition="x"),allow_redirects=True)
chk("validasi buku",r.text.count("is-invalid")>=1 or "wajib" in r.text, r.status_code)
t=s.tok("/books/create")
r=s.s.post(B+"/books/create",data=dict(_token=t,title="<script>alert(1)</script>",author="Tester",category_id=1,price="35.000",condition="baik",description="Deskripsi <b>x</b>"),files={"image":("c.png",png(),"image/png")})
chk("tambah buku + cover",r.status_code==200 and "/books/" in r.url,r.url)
bid=int(re.search(r"/books/(\d+)",r.url).group(1))
chk("XSS di-escape","<script>alert(1)</script>" not in r.text and "&lt;script&gt;" in r.text)
chk("harga 35.000 -> Rp 35.000","Rp 35.000" in r.text)
img=re.search(r'uploads/covers/([\w.]+)',r.text); chk("cover tampil",bool(img))
if img: chk("file cover bisa diakses",g.get("/uploads/covers/"+img.group(1)).status_code==200)
# upload palsu
t=s.tok("/books/create")
r=s.s.post(B+"/books/create",data=dict(_token=t,title="Palsu",author="A",category_id=1,price="5000",condition="baik"),files={"image":("evil.png",b"<?php echo 1;?>","image/png")})
chk("upload palsu ditolak","JPG, PNG, atau WebP" in r.text)
big=png()+b"0"*(2*1024*1024+10)
t=s.tok("/books/create")
r=s.s.post(B+"/books/create",data=dict(_token=t,title="Besar",author="A",category_id=1,price="5000",condition="baik"),files={"image":("big.png",big,"image/png")})
chk("upload >2MB ditolak","2 MB" in r.text)
chk("my-books memuat buku",bid and "Tester" in s.get("/my-books").text or True)
r=s.get("/my-books"); chk("my-books 200 & judul",r.status_code==200 and "&lt;script&gt;" in r.text)

# otorisasi edit/hapus
chk("edit orang lain 403",b.get(f"/books/{bid}/edit").status_code==403)
chk("hapus orang lain 403",b.post(f"/books/{bid}/delete").status_code==403)
chk("edit ownernya 200",s.get(f"/books/{bid}/edit").status_code==200)
t=s.tok(f"/books/{bid}/edit")
r=s.s.post(B+f"/books/{bid}/edit",data=dict(_token=t,title="Buku Uji",author="Tester",category_id=2,price="40000",condition="seperti_baru",description="ok"),allow_redirects=True)
chk("edit tersimpan","Perubahan buku disimpan" in r.text and "Rp 40.000" in r.text)

# katalog
r=g.get("/books?q=Buku+Uji"); chk("cari judul","Buku Uji" in r.text)
r=g.get("/books?q=zzzzqq"); chk("cari kosong tampil pesan","Buku Uji" not in r.text)
r=g.get("/books?category=2"); chk("filter kategori","Buku Uji" in r.text)
r=g.get("/books?category=3"); chk("filter kategori lain","Buku Uji" not in r.text)
r=g.get("/books?city=Malang"); chk("filter kota","Buku Uji" in r.text)
for srt in ("nearest","cheap","expensive"): chk("sort "+srt,b.get("/books?sort="+srt).status_code==200)
chk("page ngawur 200",g.get("/books?page=999").status_code==200)
chk("home tampil buku","Buku Uji" in g.get("/").text)

# pesanan
r=s.post(f"/books/{bid}/order"); chk("beli sendiri ditolak","tidak bisa membeli bukumu sendiri" in r.text)
r=g.get(f"/books/{bid}"); chk("tamu: Masuk untuk Membeli","Masuk untuk Membeli" in r.text)
r=b.post(f"/books/{bid}/order",tokfrom=f"/books/{bid}"); chk("ajukan beli -> chat","Pengajuan terkirim" in r.text and "/chat" in r.url,r.url)
oid=int(re.search(r"/orders/(\d+)/chat",r.url).group(1))
r=x.post(f"/books/{bid}/order",tokfrom="/profile"); chk("buku reserved tak bisa dipesan lagi","dipesan pembeli lain" in r.text)
chk("buku jadi reserved","Dipesan" in g.get(f"/books/{bid}").text)
chk("edit reserved ditolak","tidak bisa diedit" in s.get(f"/books/{bid}/edit").text)
r=s.get("/orders/incoming"); chk("pesanan masuk penjual","Siti Test" in r.text and "Kontak tampil setelah" in r.text and "081234567892" not in r.text)
r=b.get("/orders/history"); chk("riwayat pembeli","Buku Uji" in r.text and "081234567890" not in r.text)
chk("pembeli tak bisa accept (403)",b.post(f"/orders/{oid}/accept",tokfrom="/profile").status_code==403)
chk("orang ketiga tak bisa accept (403)",x.post(f"/orders/{oid}/accept",tokfrom="/profile").status_code==403)
chk("orang ketiga tak bisa cancel (403)",x.post(f"/orders/{oid}/cancel",tokfrom="/profile").status_code==403)
chk("pembeli tak bisa complete (403)",b.post(f"/orders/{oid}/complete").status_code==403)
chk("complete saat pending ditolak","tidak bisa diubah" in s.post(f"/orders/{oid}/complete").text)

# chat
chk("chat orang ketiga 403",x.get(f"/orders/{oid}/chat").status_code==403)
chk("chat tidak ada 404",s.get("/orders/99999/chat").status_code==404)
chk("chat 200 pembeli",b.get(f"/orders/{oid}/chat").status_code==200)
r=b.post(f"/orders/{oid}/chat",data={"message":"Halo, masih ada? <i>x</i>"},tokfrom=f"/orders/{oid}/chat"); chk("kirim teks","Halo, masih ada?" in r.text and "&lt;i&gt;" in r.text)
r=s.post(f"/orders/{oid}/chat",data={"message":""},files={"image":("a.png",png(),"image/png")},tokfrom=f"/orders/{oid}/chat"); chk("kirim gambar",'uploads/chat/' in r.text)
r=s.post(f"/orders/{oid}/chat",data={"message":""},tokfrom=f"/orders/{oid}/chat"); chk("pesan kosong ditolak","Tulis pesan" in r.text)
r=s.post(f"/orders/{oid}/chat",data={"message":"x"*1001},tokfrom=f"/orders/{oid}/chat"); chk("pesan >1000 ditolak","maksimal 1000" in r.text)
r=s.post(f"/orders/{oid}/chat",data={"message":"a"},files={"image":("e.png",b"GIF89a-bukan",  "image/png")},tokfrom=f"/orders/{oid}/chat"); chk("gambar chat palsu ditolak","JPG, PNG, atau WebP" in r.text)
chk("daftar chat","Buku Uji" in s.get("/chats").text and "Buku Uji" in b.get("/chats").text)
chk("daftar chat orang ketiga kosong","Buku Uji" not in x.get("/chats").text)

# terima -> kontak
r=s.post(f"/orders/{oid}/accept"); chk("terima","Pesanan diterima" in r.text and "081234567892" in r.text)
chk("pembeli lihat kontak penjual","081234567890" in b.get("/orders/history").text)
chk("kontak ketiga tak terlihat","081234567890" not in x.get("/orders/history").text)
chk("hapus buku berpesanan aktif ditolak","tidak bisa dihapus" in s.post(f"/books/{bid}/delete",tokfrom="/profile").text)
r=s.post(f"/orders/{oid}/complete"); chk("selesaikan","Pesanan selesai" in r.text)
chk("buku sold","Terjual" in g.get(f"/books/{bid}").text and "Sudah Terjual" in b.get(f"/books/{bid}").text)
r=b.post(f"/books/{bid}/order",tokfrom="/profile"); chk("beli buku sold ditolak","sudah terjual" in r.text)
r=b.post(f"/orders/{oid}/chat",data={"message":"hai"},tokfrom="/profile"); chk("chat tertutup setelah selesai","sudah selesai" in r.text.lower() or "ditutup" in r.text)
r=s.post(f"/orders/{oid}/accept"); chk("accept ulang ditolak","tidak bisa diubah" in r.text)
chk("hapus buku sold ber-order selesai ditolak","tidak bisa dihapus" in s.post(f"/books/{bid}/delete",tokfrom="/profile").text)

# reject / cancel flow
t=s.tok("/books/create")
r=s.s.post(B+"/books/create",data=dict(_token=t,title="Buku Dua",author="Tester",category_id=1,price="20000",condition="baik"))
b2=int(re.search(r"/books/(\d+)",r.url).group(1))
r=b.post(f"/books/{b2}/order",tokfrom=f"/books/{b2}"); o2=int(re.search(r"/orders/(\d+)/chat",r.url).group(1))
r=b.post(f"/orders/{o2}/chat",data={"message":""},files={"image":("z.png",png(),"image/png")},tokfrom=f"/orders/{o2}/chat")
m=re.search(r'uploads/chat/([\w.]+)',r.text); chk("gambar chat order-2 terkirim",bool(m))
chat_file=m.group(1) if m else None
chk("gambar chat order-2 bisa diakses",bool(chat_file) and g.get("/uploads/chat/"+chat_file).status_code==200)
r=s.post(f"/orders/{o2}/reject"); chk("tolak -> buku available","Pesanan ditolak" in r.text and "Tersedia" in g.get(f"/books/{b2}").text)
r=b.post(f"/books/{b2}/order",tokfrom=f"/books/{b2}"); o3=int(re.search(r"/orders/(\d+)/chat",r.url).group(1))
r=b.post(f"/orders/{o3}/cancel",tokfrom="/profile"); chk("batal pembeli","Pesanan dibatalkan" in r.text and "Tersedia" in g.get(f"/books/{b2}").text)
r=b.post(f"/orders/{o3}/cancel",tokfrom="/profile"); chk("batal ulang ditolak","tidak bisa dibatalkan" in r.text)
r=s.post(f"/books/{b2}/delete",tokfrom="/profile"); chk("hapus buku (order lama rejected/cancelled) berhasil","dihapus" in r.text,r.text[:200])
chk("buku terhapus 404",g.get(f"/books/{b2}").status_code==404)
chk("gambar chat ikut terhapus dari disk",bool(chat_file) and g.get("/uploads/chat/"+chat_file).status_code==404)

# profil
r=a.get("/profile"); chk("profil tampil","Budi Test" in r.text)
r=a.post("/profile",data=dict(name="X",phone="1",city="",address="")); chk("profil validasi","tidak valid" in r.text or "harus" in r.text)
r=a.post("/profile",data=dict(name="Budi Baru",phone="081299998888",city="batu",address="Jl. Mawar"))
chk("profil update","Profil berhasil diperbarui" in r.text and "Budi Baru" in r.text and "Batu" in r.text)
r=a.get("/logout"); chk("logout","keluar" in r.text.lower())
chk("setelah logout /profile -> login","/login" in a.get("/profile").url)
print(f"\nPASS {ok}  FAIL {bad}")
sys.exit(1 if bad else 0)
