#include<stdio.h>
#include<time.h>
int main()
{
	int n,i,j,temp,a[50],min,b[50],pos1=-1,pos2=-1,key,low,high,mid;
	clock_t start,end;
	double time_taken;
	
	printf("enter elemt");
	scanf("%d",&n);
	
	printf("enter array elemet");
	for(i=0;i<n;i++)
	{
		scanf("%d",&a[i]);
		b[i]=a[i];
	}
	
	printf("serach element");
	scanf("%d",&key);
	
	for(i=0;i<n;i++)
	{
		if(a[i]==key)
		pos1=i;
	}
	if(pos1!=-1)
	{
		printf("found at %d",pos1+1);
		
	}
	else
	{
		printf("not found");
	}
	
		for(i=0;i<n;i++)
		{
			for(j=0;j<n-i-1;j++)
			{
				if(b[i]>b[i+1])
				temp=b[i];
				b[i]=b[i+1];
				b[i+1]=temp;
			}
		low=0;
		high=n-1;
		while(low<=high)
		{
			mid=(low+high)/2;
			if(b[mid]==key)
			{
				pos2=mid;
				break;
			}
			else if(key<b[mid])
				high=mid-1;
				else
				low=mid+1;
		}
		if(pos2!=-1)
		{
			printf("found at %d",pos1+1);
		
		}
		else
		{
			printf("not found");
		}
	
	}
	return 0;
}
