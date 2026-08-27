import socket
s = socket.socket(socket.AF_INET,socket.SOCK_STREAM)
s.bind(('0.0.0.0',4444))
s.listen(3)
cmd = ''
conn,addr=s.accept()
print('waiting for connections')
while True:
    try:
       cmd=input('$ ')
       cmd=cmd.replace("\\", "")
       conn.send(bytes(cmd,'ascii'))
       print(conn.recv(4096).decode('ascii'))
    except KeyboardInterrupt:
       s.close()
       break
   
    
