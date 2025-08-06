FROM python

COPY websockify-0.13.0.tar.gz /

RUN python3 -m pip install websockify-0.13.0.tar.gz
RUN rm -rf /websockify-0.13.0 /root/.cache

VOLUME /data

EXPOSE 80
EXPOSE 443

WORKDIR /opt/websockify

ENTRYPOINT ["/usr/local/bin/websockify"]
CMD ["--help"]
