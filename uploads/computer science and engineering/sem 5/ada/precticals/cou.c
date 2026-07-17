#include<stdio.h>
int main()
{
	int a[8]={3,2,1,0,2,1,2,3},i,j,k=3,n=8;
	int c[k],b[8];
	
	for(i=0;i<=k;i++);
	c[i]=0;
	
	for(j=0;j<=n-1;j++)
	c[a[j]]=c[a[j]]+1;
	
	for(i=1;i<=k;i++);
	c[i]=c[i]+c[i-1];
	
	for(j=n-1;j>=0;j--)
	b[c[a[j]]-1]=a[j];
	c[a[j]]=c[a[j]]-1;
	
	printf("anc");
	for(i=0;i<n;i++)
	{
		printf("%d",b[i]);
	}
	return 0;
}
