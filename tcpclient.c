#include<stdio.h>
#include<string.h>
#include<sys/types.h>
#include<sys/socket.h>
#include<arpa/inet.h>
#include<netinet/in.h>
#include<unistd.h>
int main()
{
    struct sockaddr_in server;
    int lfd;
    char rev[100],str[100];
    lfd=socket(AF_INET,SOCK_STREAM,0)
    server.sin_family=AF_INET;
    server.sin_port=2000;
    server.sin_addr.s_addr=inet_addr("127.0.0.1");
    lfd=connect(lfd,(struct sockaddr*)&server,sizeof(server));
    printf("\nclient Ready...\n");
    printf("\n Enter a string:");
    fgets(str)
    send(lfd,str,sizeof(str),0);
  recv(lfd,rev,sizeof(rev),0);
  printf("\nReversed string is:%s\n",rev);
  close(lfd)
  return 0;

}
